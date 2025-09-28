<?php

namespace CNT\User\Jobs\Auth;

use CNT\User\Models\User;
use CNT\User\Notifications\Auth\VerificationCodeMailNotification;
use CNT\User\Notifications\Auth\VerificationCodeMobileNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendVerificationCodeJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $maxExceptions = 2;

    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function __construct(public User $user,  public string $verificationType)
    {
        $this->onQueue('verification');
    }

    public function handle(): void
    {
        try {
            if ($this->verificationType === 'email' && $this->user->email) {
                $this->user->notify(new VerificationCodeMailNotification());
            }
            if ($this->verificationType === 'mobile' && $this->user->mobile) {
                $this->user->notify(new VerificationCodeMobileNotification());
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send verification code', [
                'user_id' => $this->user->id,
                'verification_type' => $this->verificationType,
                'error' => $e->getMessage(),
                'attempts' => $this->attempts()
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        \Log::error('Verification code job failed permanently', [
            'user_id' => $this->user->id,
            'verification_type' => $this->verificationType,
            'error' => $exception->getMessage(),
            'max_attempts_reached' => true
        ]);
        $this->user->update(['status' => 'verification_failed']);
    }

    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(10);
    }
}
