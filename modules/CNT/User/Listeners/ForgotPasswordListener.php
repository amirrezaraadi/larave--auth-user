<?php

namespace CNT\User\Listeners;

use CNT\User\Events\Auth\UserVerifiedEvent;
use CNT\User\Events\ForgotPasswordEvent;
use CNT\User\Jobs\Auth\SendWelcomeNotificationJob;
use CNT\User\Jobs\ForgotPasswordJob;
use Illuminate\Support\Facades\Log;

class ForgotPasswordListener
{

    public $tries = 3;
    public $maxExceptions = 3;
    public function __construct()
    {
        //
    }

    public function handle(ForgotPasswordEvent $event): void
    {
        ForgotPasswordJob::dispatch(
            $event->user,
            $event->verificationType
        )->onQueue('forgot_password');
    }

}
