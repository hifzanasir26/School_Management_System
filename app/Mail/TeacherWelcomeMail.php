<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TeacherWelcomeMail extends Mailable
{
use Queueable, SerializesModels;

    public $teacher;
    public $plainPassword;

    public function __construct($teacher, $plainPassword)
    {
        $this->teacher = $teacher;
        $this->plainPassword = $plainPassword;
    }

    public function build()
    {
        return $this->subject('Your Teacher Portal Login Details')
                    ->view('emails.teacher_welcome');
    }
}
