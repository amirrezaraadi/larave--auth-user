<?php

namespace CNT\User\Notifications\Auth;

use CNT\User\Models\User;
use CNT\User\Notifications\Channels\VerifySmsChannel;
use CNT\User\Services\CodeService;
use Cryptommer\Smsir\Objects\Parameters;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordMobileNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [VerifySmsChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toSms(object $notifiable)
    {
        $code = random_int(11111111 , 99999999);
        $user = User::query()->findOrFail($notifiable->id);
        $user->update([
           'password' => Hash::make($code),
        ]);
        return [
            'mobile' => $notifiable->mobile,
            'template_id' => config('smsir.verifyTemplateId'),
            'parameters' => [
                new Parameters('code', $code),
            ],
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
