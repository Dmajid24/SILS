<?php

namespace App\Mail;

use App\Models\RegistrationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;
    public $otp;

    public function __construct(RegistrationRequest $registration, string $otp)
    {
        $this->registration = $registration;
        $this->otp = $otp;
    }

    public function build()
    {
        return $this
            ->subject('Email Verification Code')
            ->view('emails.registration-otp');
    }
}