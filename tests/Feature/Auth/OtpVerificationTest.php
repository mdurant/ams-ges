<?php

namespace Tests\Feature\Auth;

use App\Models\OneTimeCode;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_otp_codes_are_hashed_and_can_verify_user_email(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();
        $code = app(OtpService::class)->issue($user);

        $otp = OneTimeCode::query()->firstOrFail();

        $this->assertNotSame($code, $otp->code_hash);
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        app(OtpService::class)->verify($user, $code);
        $user->markEmailAsVerified();

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertNotNull($otp->fresh()->consumed_at);
    }

    public function test_invalid_otp_does_not_verify_user(): void
    {
        Notification::fake();

        $this->expectException(ValidationException::class);

        $user = User::factory()->unverified()->create();
        app(OtpService::class)->issue($user);

        app(OtpService::class)->verify($user, '000000');

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
