<?php

namespace App\Livewire\Auth;

use App\Models\OneTimeCode;
use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class VerifyEmailCode extends Component
{
    public string $code = '';

    public function verify(OtpService $otpService): void
    {
        $this->validate([
            'code' => ['required', 'digits:6'],
        ]);

        if (RateLimiter::tooManyAttempts($this->rateKey(), 5)) {
            throw ValidationException::withMessages([
                'code' => 'Demasiados intentos de verificación. Espera unos minutos.',
            ]);
        }

        RateLimiter::hit($this->rateKey(), 300);

        $user = Auth::user();
        $otpService->verify($user, $this->code, OneTimeCode::PURPOSE_EMAIL_VERIFICATION);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        RateLimiter::clear($this->rateKey());
        session()->flash('status', 'Cuenta verificada correctamente.');

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function resend(OtpService $otpService): void
    {
        if (RateLimiter::tooManyAttempts($this->resendRateKey(), 3)) {
            throw ValidationException::withMessages([
                'code' => 'Espera antes de solicitar otro código.',
            ]);
        }

        RateLimiter::hit($this->resendRateKey(), 600);
        $otpService->issue(Auth::user(), OneTimeCode::PURPOSE_EMAIL_VERIFICATION);

        session()->flash('status', 'Te enviamos un nuevo código de verificación.');
    }

    public function render()
    {
        return view('livewire.auth.verify-email-code')->layout('layouts.guest');
    }

    private function rateKey(): string
    {
        return 'verify-email:'.Auth::id().'|'.request()->ip();
    }

    private function resendRateKey(): string
    {
        return 'resend-email-code:'.Auth::id().'|'.request()->ip();
    }
}
