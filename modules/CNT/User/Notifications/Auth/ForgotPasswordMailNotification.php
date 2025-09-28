<?php

namespace CNT\User\Notifications\Auth;

use CNT\User\Mail\Auth\ForgotPasswordMail;
use CNT\User\Models\User;
use CNT\User\Services\CodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ForgotPasswordMailNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): ForgotPasswordMail
    {
        $code = random_int(11111111 , 99999999);
        $user = User::query()->find($notifiable->id);
        $user->update([
            'password' => Hash::make($code),
        ]);
        return (new ForgotPasswordMail($code))->to($notifiable->email);
    }


    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'رمز شما تعقیر کرد ',
            'message' => "سلام {$notifiable->name} رمز اکانت شما تعقیر پیدا کرد.",
            'type' => 'fortgot-password',
        ];
    }
}
