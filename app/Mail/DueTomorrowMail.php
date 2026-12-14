<?php

namespace App\Mail;

use App\Models\Borrowings;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;

class DueTomorrowMail extends Mailable
{
    use Queueable, SerializesModels;

    public $borrowing;

    public function __construct(Borrowings $borrowing)
    {
        $this->borrowing = $borrowing;
    }

    public function build()
    {
        return $this
            ->subject('📚 Reminder: Book Due Tomorrow')
            ->view('emails.due-tomorrow');
    }
}