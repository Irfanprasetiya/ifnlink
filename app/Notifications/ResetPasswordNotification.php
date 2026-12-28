<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends BaseResetPassword
{
    /**
     * Bangun email reset password dengan link yang menyertakan username.
     */
    public function toMail($notifiable): MailMessage
    {
        // ✅ Link reset menyertakan token + username
        $url = url(route('password.reset', [
            'token' => $this->token,
            'username' => $notifiable->username,
        ], false));

        $expire = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Reset Password - ' . config('app.name'))
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Anda menerima email ini karena ada permintaan reset password untuk akun Anda.')
            ->action('Reset Password', $url)
            ->line('Link ini akan kedaluwarsa dalam ' . $expire . ' menit.')
            ->line('Jika Anda tidak meminta reset password, abaikan email ini. Password Anda tidak akan berubah.');
    }
}