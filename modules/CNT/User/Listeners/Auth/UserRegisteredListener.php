<?php

namespace CNT\User\Listeners\Auth;

use CNT\User\Events\Auth\UserRegisteredEvent;
use CNT\User\Jobs\Auth\SendVerificationCodeJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UserRegisteredListener implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $maxExceptions = 3;

    public function handle(UserRegisteredEvent $event): void
    {
        SendVerificationCodeJob::dispatch(
            $event->user,
            $event->verificationType
        )->onQueue('registration');
    }

    public function failed(UserRegisteredEvent $event, \Throwable $exception): void
    {
        \Log::error('Failed to handle user registration', [
            'user_id' => $event->user->id,
            'verification_type' => $event->verificationType,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
