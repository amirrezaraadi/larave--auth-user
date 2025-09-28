<?php

namespace CNT\User\Notifications\Channels;

use Illuminate\Notifications\Notification;
use CNT\User\Services\CodeService;
use Cryptommer\Smsir\Objects\Parameters;
use Cryptommer\Smsir\Smsir;
class WelcomeSmsChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (! method_exists($notification, 'toSms')) {
            return;
        }

        $message = $notification->toSms($notifiable);
        $send = Smsir::Send();
        $send->Verify(
            $message['mobile'],
            $message['template_id'],
            $message['parameters']
        );
    }
}
