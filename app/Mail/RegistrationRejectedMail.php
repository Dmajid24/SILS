<?php

namespace App\Mail;

use App\Models\RegistrationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;
    public $reason;

    public function __construct(RegistrationRequest $registration, string $reason)
    {
        $this->registration = $registration;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this
            ->subject(__('registration_requests.email.rejected_subject'))
            ->view('emails.registration-rejected');
    }
}