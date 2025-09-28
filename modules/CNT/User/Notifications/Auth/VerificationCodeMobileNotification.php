<?php

namespace CNT\User\Notifications\Auth;

use CNT\User\Notifications\Channels\VerifySmsChannel;
use CNT\User\Services\CodeService;
use Cryptommer\Smsir\Objects\Parameters;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VerificationCodeMobileNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        return [VerifySmsChannel::class];
    }

    public function toSms(object $notifiable): array
    {
        $code = CodeService::generate();
        CodeService::store($notifiable->id, $code, now()->addMinutes(10), 'mobile');
        return [
            'mobile' => $notifiable->mobile,
            'template_id' => config('smsir.verifyTemplateId'),
            'parameters' => [
                new Parameters('code', $code),
            ],
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
