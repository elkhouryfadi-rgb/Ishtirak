<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Phone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Login and logout. The user can log in with their EMAIL or their PHONE number.
 *
 * HOW PASSWORDS ARE PROTECTED
 * ---------------------------
 * Sign up / create user:
 *   The password is never saved as plain text. The User model casts 'password' => 'hashed',
 *   so Laravel turns it into a bcrypt hash before saving, e.g. "$2y$12$WpwA/QGi...".
 *   A hash is ONE-WAY: it can never be turned back into the password (no decryption),
 *   so even someone who steals the database cannot read the passwords.
 *
 * Login:
 *   1. Find the user by email (if it contains "@") or by phone number.
 *   2. Hash::check() hashes the typed password the same way and compares it with the saved hash.
 *   3. Same  -> the user can enter.   Different -> refused.
 */
class AuthController extends Controller
{
    private const FAILED = 'Wrong email/phone or password, or the account is disabled.';

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Enter your email or phone number.',
        ]);

        // 1. Find the user by email or phone.
        $user = $this->findUser(trim($credentials['login']));

        // 2. Compare the typed password with the saved hash.
        $passwordMatches = $user && Hash::check($credentials['password'], $user->password);

        // 3. Not found, wrong password, or disabled account -> cannot enter.
        //    (Same message for all, so nobody can guess which emails / phones exist.)
        if (! $passwordMatches || ! $user->is_active) {
            throw ValidationException::withMessages(['login' => self::FAILED]);
        }

        // If the hashing settings got stronger since this password was saved, re-hash it.
        if (Hash::needsRehash($user->password)) {
            $user->forceFill(['password' => $credentials['password']])->save();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** "@" in it -> email, otherwise treat it as a phone number. */
    private function findUser(string $login): ?User
    {
        if (str_contains($login, '@')) {
            return User::where('email', strtolower($login))->first();
        }

        $phone = Phone::normalize($login);

        return $phone ? User::where('phone', $phone)->first() : null;
    }
}
