<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendTwoFactorCode extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Two-Factor Authentication Code')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your secure login code is: ' . $notifiable->two_factor_code)
            ->line('This code will expire in 10 minutes.')
            ->line('If you did not try to log in to your Control Panel, you can safely ignore this email.');
    }
}