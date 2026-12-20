<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Throwable;

class VerifyEmailController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('register');
        }

        return view('auth.verify', ['email' => $user->email]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('register');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.digits' => 'The code must be 6 digits.',
        ]);

        if (! $user->hasValidVerificationCode($request->input('code'))) {
            return back()->withErrors(['code' => 'That code is wrong or has expired.']);
        }

        $user->markEmailAsVerified();
        $request->session()->forget('verify_user_id');

        return redirect()->route('login')
            ->with('success', 'Email verified. You can log in now.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('register');
        }

        // One new code per minute per user.
        $key = 'resend-code:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors(['resend' => "Please wait {$seconds} seconds before asking for another code."]);
        }

        try {
            $user->sendVerificationCode();
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['resend' => 'We could not send the email. Check your internet connection and try again.']);
        }

        RateLimiter::hit($key, 60);

        return back()->with('status', 'A new code has been sent. Check your inbox and spam folder.');
    }

    /** The unverified user who just registered in this browser session. */
    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('verify_user_id');

        return $id ? User::whereNull('email_verified_at')->find($id) : null;
    }
}
