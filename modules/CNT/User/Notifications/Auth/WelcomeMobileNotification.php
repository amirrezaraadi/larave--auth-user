<?php

namespace CNT\User\Notifications\Auth;

use CNT\User\Notifications\Channels\WelcomeSmsChannel;
use Cryptommer\Smsir\Objects\Parameters;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class WelcomeMobileNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }


    public function via(object $notifiable): array
    {
        return ['database'];
    }


    public function toMail(object $notifiable)
    {

    }

    public function toArray(object $notifiable): array
    {
        Log::info('mobile notification');
        return [
            'title' => 'خوش آمدید!',
            'message' => "سلام {$notifiable->name} عزیز،\n\nاز اینکه به جمع کاربران ما پیوستید بسیار خوشحالیم! 🎉\nحضور شما برای ما ارزشمند است و امیدواریم تجربه‌ای لذت‌بخش و مفید در سایت ما داشته باشید.",
            'type' => 'welcome',
        ];
    }
}
