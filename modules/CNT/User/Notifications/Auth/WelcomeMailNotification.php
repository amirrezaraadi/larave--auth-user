<?php

namespace CNT\User\Notifications\Auth;

use CNT\User\Mail\Auth\SendMessageWelcomeMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WelcomeMailNotification extends Notification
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

    public function toMail(object $notifiable): SendMessageWelcomeMail
    {
        return (new SendMessageWelcomeMail($notifiable->name))->to($notifiable->email);
    }


    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
