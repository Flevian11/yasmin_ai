<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmailOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $code,
        public int $minutesValid = 10
    ) {}

    public function build()
    {
        return $this->subject('Your Yasmin AI verification code')
            ->view('emails.verify-otp');
    }
}