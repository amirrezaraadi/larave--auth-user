<?php

namespace CNT\User\Jobs\Auth;

use CNT\User\Models\User;
use CNT\User\Notifications\Auth\WelcomeMailNotification;
use CNT\User\Notifications\Auth\WelcomeMobileNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendWelcomeNotificationJob implements ShouldQueue
{
    use Queueable;


    public function __construct(public User $user,  public string $verificationType)
    {
        $this->onQueue('welcome');
    }

    public function handle(): void
    {
        try {
            if ($this->verificationType === 'email' && $this->user->email) {
                $this->user->notify(new WelcomeMailNotification());
            } elseif ($this->verificationType === 'mobile' && $this->user->mobile) {
                $this->user->notify(new WelcomeMobileNotification());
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
