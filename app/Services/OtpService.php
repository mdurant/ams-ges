<?php

namespace App\Services;

use App\Models\OneTimeCode;
use App\Models\User;
use App\Notifications\AccountVerificationCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public function issue(User $user, string $purpose = OneTimeCode::PURPOSE_EMAIL_VERIFICATION): string
    {
        return DB::transaction(function () use ($user, $purpose): string {
            OneTimeCode::query()
                ->where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            $code = (string) random_int(100000, 999999);

            OneTimeCode::query()->create([
                'user_id' => $user->id,
                'purpose' => $purpose,
                'code_hash' => Hash::make($code),
                'last_sent_at' => now(),
                'expires_at' => now()->addMinutes(10),
            ]);

            $user->notify(new AccountVerificationCode($code));

            return $code;
        });
    }

    public function verify(User $user, string $code, string $purpose = OneTimeCode::PURPOSE_EMAIL_VERIFICATION): void
    {
        $otp = OneTimeCode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest()
            ->first();

        if (! $otp || $otp->isExpired()) {
            throw ValidationException::withMessages([
                'code' => 'El código expiró. Solicita uno nuevo.',
            ]);
        }

        if ($otp->attempts >= 5) {
            throw ValidationException::withMessages([
                'code' => 'Se alcanzó el máximo de intentos. Solicita un nuevo código.',
            ]);
        }

        $otp->increment('attempts');

        if (! $otp->matches($code)) {
            throw ValidationException::withMessages([
                'code' => 'El código ingresado no es válido.',
            ]);
        }

        $otp->consume();
    }
}
