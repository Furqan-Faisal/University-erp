<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeStudentMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $studentName,
        public string $registrationNo,
        public string $loginPassword,
    ) {}

    public function build()
    {
        return $this->subject('Welcome to University ERP — Your Login Details')
            ->view('emails.welcome-student');
    }
}
