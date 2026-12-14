<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowings;
use Illuminate\Support\Facades\Mail;
use App\Mail\BorrowLateReminderMail;

class SendLateReminder extends Command
{
    protected $signature = 'library:late-reminder';

    protected $description = 'Send overdue reminder';

    public function handle()
    {
        $borrowings = Borrowings::with('user','book')
            ->where('status','borrowed')
            ->whereDate('due_date','<',today())
            ->get();

        foreach($borrowings as $borrowing){

            $borrowing->update([
                'status'=>'late'
            ]);

            Mail::to($borrowing->user->email)
                ->send(new BorrowLateReminderMail($borrowing));

            $this->info($borrowing->user->email);
        }

        $this->info('Finished');
    }
}