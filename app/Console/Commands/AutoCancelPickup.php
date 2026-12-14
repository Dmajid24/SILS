<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowings;
use App\Mail\BorrowCancelledMail;
use Illuminate\Support\Facades\Mail;

class AutoCancelPickup extends Command
{
    protected $signature = 'library:auto-cancel';

    protected $description = 'Automatically cancel approved borrowings after 12 hours';

    public function handle()
    {
        $borrowings = Borrowings::with('user','book')
            ->where('status', 'approved')
            ->whereNotNull('pickup_expired_at')
            ->where('pickup_expired_at', '<=', now())
            ->get();

        foreach ($borrowings as $borrowing) {

            $borrowing->update([
                'status' => 'cancelled'
            ]);

            Mail::to($borrowing->user->email)
                ->send(new BorrowCancelledMail($borrowing));

            $this->info("Cancelled : {$borrowing->id}");
        }

        $this->info("Finished");
    }
}