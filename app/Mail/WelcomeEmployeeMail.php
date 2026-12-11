<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeEmployeeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $employeeName,
        public string $employeeCode,
        public string $loginEmail,
        public string $loginPassword,
        public array $roles,
    ) {}

    public function build()
    {
        return $this->subject('Welcome to University ERP — Your Login Details')
            ->view('emails.welcome-employee');
    }
}
