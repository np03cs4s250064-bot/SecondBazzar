<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Mail\PasswordResetMail;
use App\Mail\VerificationCodeMail;
use Database\Factories\UserFactory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'verification_code', 'verification_code_expires_at', 'reset_code', 'reset_code_expires_at'])]
#[Hidden(['password', 'remember_token', 'verification_code', 'reset_code'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verification_code_expires_at' => 'datetime',
            'reset_code_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Create a new 6-digit code, store its hash and email it to the user.
     */
    public function sendVerificationCode(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'verification_code' => Hash::make($code),
            'verification_code_expires_at' => now()->addMinutes(10),
        ])->save();

        // Retry a short network blip (e.g. Wi-Fi DNS dropping) before giving up.
        retry(3, fn () => Mail::to($this->email)->send(new VerificationCodeMail($this->name, $code)), 2000);
    }

    /**
     * Create a 6-digit password reset code, store its hash and email it.
     */
    public function sendPasswordResetCode(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'reset_code' => Hash::make($code),
            'reset_code_expires_at' => now()->addMinutes(10),
        ])->save();

        retry(3, fn () => Mail::to($this->email)->send(new PasswordResetMail($this->name, $code)), 2000);
    }

    public function hasValidResetCode(string $code): bool
    {
        return $this->reset_code
            && $this->reset_code_expires_at?->isFuture()
            && Hash::check($code, $this->reset_code);
    }

    public function hasValidVerificationCode(string $code): bool
    {
        return $this->verification_code
            && $this->verification_code_expires_at?->isFuture()
            && Hash::check($code, $this->verification_code);
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_expires_at' => null,
        ])->save();
    }
}
