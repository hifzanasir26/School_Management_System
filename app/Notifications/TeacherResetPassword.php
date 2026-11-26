<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TeacherResetPassword extends Notification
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
        $url = route('teacher.password.reset', [
            'token' => $this->token,
            'email' => $this->email
        ]);

        return (new MailMessage)
            ->subject('Reset Your Teacher Password')
            ->line('You requested a password reset for your teacher account.')
            ->action('Reset Password', $url)
            ->line('This link expires in 60 minutes.')
            ->line('If you didn\'t request this, ignore this email.');
    }
}