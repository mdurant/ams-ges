<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountVerificationCode extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly string $code) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Código de verificación AMS GES')
            ->greeting('Verificación de cuenta')
            ->line('Usa el siguiente código de 6 dígitos para activar tu cuenta.')
            ->line($this->code)
            ->line('El código expira en 10 minutos. Si no solicitaste este acceso, ignora este mensaje.');
    }
}
