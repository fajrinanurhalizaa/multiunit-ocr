<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = $this->resetUrl($notifiable);
        $expire = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('[PSB Darussalam] Reset Password')
            ->view('emails.reset-password', [
                'nama' => $notifiable->nama_lengkap ?? 'Santri',
                'url' => $url,
                'expire' => $expire,
            ]);
    }
}
