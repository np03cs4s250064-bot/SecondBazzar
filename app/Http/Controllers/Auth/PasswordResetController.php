<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /** Email a 6-digit code, then move on to the page where it is entered. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'string', 'email']]);

        if ($error = $this->sendCode($data['email'])) {
            return back()->withInput()->withErrors(['email' => $error]);
        }

        $request->session()->put('reset_email', $data['email']);

        // Same result whether or not the email exists, so emails can't be probed.
        return redirect()->route('password.reset');
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password', ['email' => $email]);
    }

    public function resend(Request $request): RedirectResponse
    {
        $email = $request->session()->get('reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        if ($error = $this->sendCode($email)) {
            return back()->withErrors(['resend' => $error]);
        }

        return back()->with('status', 'A new code has been sent. Check your inbox and spam folder.');
    }

    /** Step 2: check the 6-digit code. */
    public function verify(Request $request): RedirectResponse
    {
        $email = $request->session()->get('reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $data = $request->validate(['code' => ['required', 'digits:6']], [
            'code.digits' => 'Enter the 6-digit code from your email.',
        ]);

        $user = User::whereRaw('lower(email) = ?', [mb_strtolower($email)])->first();

        if (! $user || ! $user->hasValidResetCode($data['code'])) {
            return back()->withErrors(['code' => 'That code is wrong or has expired.']);
        }

        $request->session()->put('reset_verified', $email);

        return redirect()->route('password.new');
    }

    /** Step 3: choose the new password (only after the code was accepted). */
    public function newPassword(Request $request): View|RedirectResponse
    {
        if (! $this->verifiedUser($request)) {
            return redirect()->route('password.request');
        }

        return view('auth.new-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->verifiedUser($request);

        if (! $user) {
            return redirect()->route('password.request');
        }

        $data = $request->validate([
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'password.confirmed' => 'Passwords do not match.',
        ]);

        $user->forceFill([
            'password'              => $data['password'],
            'remember_token'        => Str::random(60),
            'reset_code'            => null,
            'reset_code_expires_at' => null,
            // The emailed code already proved they own this address.
            'email_verified_at'     => $user->email_verified_at ?? now(),
        ])->save();

        $request->session()->forget(['reset_email', 'reset_verified']);

        return redirect()->route('login')->with('success', 'Password updated. You can log in now.');
    }

    /** The user whose code was accepted in this session, if the code is still live. */
    private function verifiedUser(Request $request): ?User
    {
        $email = $request->session()->get('reset_verified');

        $user = $email ? User::whereRaw('lower(email) = ?', [mb_strtolower($email)])->first() : null;

        return $user && $user->reset_code && $user->reset_code_expires_at?->isFuture() ? $user : null;
    }

    /** Returns an error message, or null when the code was sent (or the email is unknown). */
    private function sendCode(string $email): ?string
    {
        // One new code per minute per email.
        $key = 'reset-code:'.Str::lower($email);

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return 'Please wait '.RateLimiter::availableIn($key).' seconds before asking for another code.';
        }

        $user = User::whereRaw('lower(email) = ?', [mb_strtolower($email)])->first();

        if ($user) {
            try {
                $user->sendPasswordResetCode();
            } catch (Throwable $e) {
                report($e);

                return 'We could not send the email. Check your internet connection and try again.';
            }
        }

        RateLimiter::hit($key, 60);

        return null;
    }
}
