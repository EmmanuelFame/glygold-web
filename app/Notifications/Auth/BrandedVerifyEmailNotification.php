<?php

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class BrandedVerifyEmailNotification extends VerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify Your GlyGold Email Address')
            ->markdown('emails.notifications.auth-verify-email', [
                'recipientName' => (string) ($notifiable->name ?? 'there'),
                'verificationUrl' => $verificationUrl,
            ]);
    }
}
