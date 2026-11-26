<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentWelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $student;
    public $plainPassword;

    public function __construct($student, $plainPassword)
    {
        $this->student = $student;
        $this->plainPassword = $plainPassword;
    }

    public function build()
    {
        return $this->subject('Your Student Portal Login Details')
                    ->view('emails.student_welcome');
    }
}
