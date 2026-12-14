<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowings;
use App\Mail\DueTomorrowMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendDueReminder extends Command
{
    protected $signature = 'library:due-reminder';

    protected $description = 'Send reminder one day before due date';

    public function handle()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();

        $borrowings = Borrowings::with('user','book')
            ->where('status','borrowed')
            ->whereDate('due_date',$tomorrow)
            ->get();

        foreach($borrowings as $borrowing){

            Mail::to($borrowing->user->email)
                ->send(new DueTomorrowMail($borrowing));

        }

        $this->info('Reminder sent.');
    }
}