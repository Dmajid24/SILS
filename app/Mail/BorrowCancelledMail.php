<?php

namespace App\Mail;

use App\Models\Borrowings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BorrowCancelledMail extends Mailable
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
            ->subject('Borrow Request Cancelled')
            ->view('emails.borrow-cancelled');
    }
}