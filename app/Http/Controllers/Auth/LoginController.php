<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role'     => ['required', 'in:buyer,seller,rider'],
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $failed = back()->withInput($request->only('email', 'role', 'remember'));

        $user = User::whereRaw('lower(email) = ?', [mb_strtolower($data['email'])])->first();

        // Same message for unknown email and wrong password so emails can't be probed.
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return $failed->withErrors(['email' => 'These credentials do not match our records.']);
        }

        if (! $user->email_verified_at) {
            $request->session()->put('verify_user_id', $user->id);
            $user->sendVerificationCode();

            return redirect()->route('verify.show');
        }

        if ($user->role !== $data['role']) {
            return $failed->withErrors(['role' => "This account is not registered as a {$data['role']}. Choose the right tab."]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
