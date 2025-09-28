<?php

namespace CNT\User\Listeners\Auth;

use CNT\User\Events\Auth\UserVerifiedEvent;
use CNT\User\Jobs\Auth\SendWelcomeNotificationJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendWelcomeNotificationListener implements ShouldQueue
{
    public $tries = 3;
    public $maxExceptions = 3;
    public function __construct()
    {
        //
    }

    public function handle(UserVerifiedEvent $event): void
    {
        SendWelcomeNotificationJob::dispatch(
            $event->user,
            $event->verificationType
        )->onQueue('registration');
    }

}
