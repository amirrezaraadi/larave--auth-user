<?php

namespace CNT\User\Notifications\Auth;

use CNT\User\Mail\Auth\VerificationCodeMail;
use CNT\User\Services\CodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class VerificationCodeMailNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): VerificationCodeMail
    {
        $code = CodeService::generate();
        CodeService::store($notifiable->id, $code, now()->addDay(), 'email');
        return (new VerificationCodeMail($code))->to($notifiable->email);
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
