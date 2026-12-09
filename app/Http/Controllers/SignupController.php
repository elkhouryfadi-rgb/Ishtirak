<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SignupVerification;
use App\Support\Phone;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

/**
 * Sign up = the owner creates an account for another user, in two steps:
 *
 *   1. The owner fills in the form and picks "send the code by Email or SMS".
 *      A random 6-digit code (valid 15 minutes) is sent to that person.
 *   2. The person tells the owner the code, the owner types it in,
 *      and only then is the account created.
 *
 * Only users with permission "page.signup" (the owner) can reach this (see routes/web.php).
 * Passwords and codes are only ever kept as one-way hashes.
 */
class SignupController extends Controller
{
    public function __construct(private SignupVerification $verification) {}

    // ---------- Step 1: the form ----------

    public function create(): View|RedirectResponse
    {
        return view('auth.signup', [
            'roles' => collect(Roles::ASSIGNABLE)->mapWithKeys(fn ($r) => [$r => Roles::label($r)]),
            'pending' => $this->verification->pending(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Put the phone in standard form first, so "03 123 456" and "+9613123456" count as the same number.
        $typedPhone = trim((string) $request->input('phone'));
        $request->merge([
            'phone' => $typedPhone === '' ? null : (Phone::normalize($typedPhone) ?? $typedPhone),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'required_if:send_code_by,sms', 'string', 'regex:/^\+[1-9]\d{6,14}$/', Rule::unique('users', 'phone')],
            'role' => ['required', Rule::in(Roles::ASSIGNABLE)],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'send_code_by' => ['required', Rule::in(['email', 'sms'])],
        ], [
            'email.unique' => 'A user with this email already exists.',
            'phone.unique' => 'A user with this phone number already exists.',
            'phone.regex' => 'This is not a valid phone number.',
            'phone.required_if' => 'Enter a phone number to send the code by SMS.',
        ]);

        $data['email'] = strtolower($data['email']);

        try {
            $this->verification->start($data, $data['send_code_by']);
        } catch (Throwable $e) {
            Log::error('Sign-up code could not be sent', ['error' => $e->getMessage()]);
            $this->verification->cancel();

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['send_code_by' => 'The code could not be sent. Check the '.($data['send_code_by'] === 'sms' ? 'phone number' : 'email').' or try the other option.']);
        }

        return redirect()->route('signup.verify');
    }

    // ---------- Step 2: type the code ----------

    public function showVerify(): View|RedirectResponse
    {
        if (! $this->verification->pending()) {
            return redirect()->route('signup.create');
        }

        return view('auth.signup-verify', [
            'pending' => $this->verification->pending(),
            'destination' => $this->verification->maskedDestination(),
            'resendWait' => $this->verification->resendWait(),
            'minutes' => SignupVerification::CODE_MINUTES,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        if (! $this->verification->pending()) {
            return redirect()->route('signup.create')->withErrors(['code' => 'Start the sign-up again.']);
        }

        $request->merge(['code' => preg_replace('/\D/', '', (string) $request->input('code'))]);
        $request->validate(['code' => ['required', 'digits:6']], [
            'code.required' => 'Enter the 6-digit code.',
            'code.digits' => 'The code has 6 digits.',
        ]);

        $result = $this->verification->check($request->input('code'));

        if ($result === 'expired') {
            return back()->withErrors(['code' => 'This code has expired (after '.SignupVerification::CODE_MINUTES.' minutes). Send a new code.']);
        }
        if ($result === 'too_many') {
            return redirect()->route('signup.create')->withErrors(['code' => 'Too many wrong codes. The sign-up was cancelled; please start again.']);
        }
        if ($result === 'wrong') {
            return back()->withErrors(['code' => 'Wrong code. '.$this->verification->wrongLeft().' tries left.']);
        }

        // Right code -> create the account.
        $pending = $this->verification->pending()['user'];

        // Someone may have taken the email/phone while we waited.
        $taken = User::where('email', $pending['email'])
            ->when($pending['phone'], fn ($q) => $q->orWhere('phone', $pending['phone']))
            ->exists();
        if ($taken) {
            $this->verification->cancel();

            return redirect()->route('signup.create')->withErrors(['email' => 'This email or phone was used by another account in the meantime.']);
        }

        $user = DB::transaction(function () use ($pending) {
            $user = User::create([
                'name' => $pending['name'],
                'email' => $pending['email'],
                'phone' => $pending['phone'],
                'password' => $pending['password_hash'],   // already a hash; Laravel keeps it as is
                'is_active' => true,
            ]);
            $user->email_verified_at = $this->verification->pending()['channel'] === 'email' ? now() : null;
            $user->save();
            $user->assignRole($pending['role']);

            return $user;
        });

        $this->verification->cancel();

        return redirect()->route('signup.create')
            ->with('success', "Account created for {$user->name} ({$user->email}".($user->phone ? ", {$user->phone}" : '').') as '.Roles::label($pending['role']).'.');
    }

    public function resend(): RedirectResponse
    {
        if (! $this->verification->pending()) {
            return redirect()->route('signup.create');
        }

        if ($wait = $this->verification->resendWait()) {
            return back()->withErrors(['code' => "Please wait {$wait} seconds before sending a new code."]);
        }

        try {
            $this->verification->sendNewCode();
        } catch (Throwable $e) {
            Log::error('Sign-up code could not be re-sent', ['error' => $e->getMessage()]);

            return back()->withErrors(['code' => 'The code could not be sent. Try again or cancel.']);
        }

        return back()->with('success', 'A new code was sent. The old code no longer works.');
    }

    public function cancel(): RedirectResponse
    {
        $this->verification->cancel();

        return redirect()->route('signup.create')->with('success', 'Sign-up cancelled.');
    }
}
