<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordCliente extends Notification
{
    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Recuperar contraseña - FASFLIX')
            ->line('Tu código de recuperación es:')
            ->line($this->token)
            ->line('Ingresa este código en la app para cambiar tu contraseña.');
    }
}