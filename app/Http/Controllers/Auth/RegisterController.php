<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // Emails are not case-sensitive: store them in lower case.
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'role'     => ['required', 'in:buyer,seller,rider'],
            'name'     => ['required', 'string', 'max:100'],
           
            'email'    => ['required', 'string', 'email', 'max:190',
                Rule::unique('users', 'email')->whereNotNull('email_verified_at')],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms'    => ['accepted'],
        ], [
            'terms.accepted'     => 'You must agree to the terms to continue.',
            'password.confirmed' => 'Passwords do not match.',
            'email.unique'       => 'An account with this email already exists.',
        ]);

        $user = User::updateOrCreate(
            ['email' => $data['email']],
            [
                'name'     => $data['name'],
                'password' => $data['password'], 
                'role'     => $data['role'],
            ]
        );

        try {
            $user->sendVerificationCode();
        } catch (Throwable $e) {
            report($e);

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'We could not send the verification email. Please try again.']);
        }

        $request->session()->put('verify_user_id', $user->id);

        return redirect()->route('verify.show');
    }
}
