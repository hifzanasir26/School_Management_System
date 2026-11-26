<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class StudentResetPassword extends Notification
{
    use Queueable;

    public $token;
    public $email;

    public function __construct($token, $email)
    {
        $this->token = $token;
        $this->email = $email;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = route('student.password.reset', [
            'token' => $this->token,
            'email' => $this->email
        ]);

        return (new MailMessage)
            ->subject('Reset Your Student Password')
            ->line('Click below to reset your password.')
            ->action('Reset Password', $url)
            ->line('Link expires in 60 minutes.');
    }
}