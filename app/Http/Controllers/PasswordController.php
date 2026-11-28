<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Any logged-in user can change their OWN password — and nothing else.
 * Only the "password" column is ever written here; name, email and role are not touched,
 * even if someone adds extra fields to the form.
 */
class PasswordController extends Controller
{
    public function edit(Request $request): View
    {
        return view('auth.change-password', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Your current password is wrong.',
            'password.different' => 'The new password must be different from the current one.',
        ]);

        $user = $request->user();
        $user->forceFill(['password' => $data['password']])->save();   // hashed automatically

        // New session id after a credential change.
        $request->session()->regenerate();

        return redirect()->route('password.edit')->with('success', 'Your password was changed.');
    }
}
