<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowings;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\BorrowApprovedMail;
use App\Mail\BorrowRejectedMail;

class BorrowingController extends Controller
{
    public function active()
    {

        $borrowed = Borrowings::with('book')
            ->where('borrower_id',auth()->id())
            ->whereIn('status',['requested', 'approved', 'borrowed'])
            ->latest()
            ->get();

        return view('user.borrowed.myBorrowed',compact('borrowed'));
    }
    
    public function history()
    {
        $history = Borrowings::with('book')
            ->where('borrower_id', auth()->id())
            ->whereIn('status', ['returned', 'rejected','cancelled'])
            ->latest()
            ->get();

        return view('user.borrowed.historyBorrowed', compact('history'));
    }


        

    public function show($id)
    {

        $borrowing = Borrowings::with('book')
            ->where('borrower_id',auth()->id())
            ->findOrFail($id);

        return view('admin.borrowings.detail',compact('borrowing'));

    }
    
    public function requestUser(Book $book)
    {
        if ($book->stock <= 0) {
            return back()->with('error','Book unavailable');
        }

        $existing = Borrowings::where('borrower_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status',['requested','borrowed'])
            ->exists();

        if($existing){
            return back()->with('error','You already borrowed or requested this book');
        }
        Borrowings::create([
            'borrower_id' => auth()->id(),
            'book_id' => $book->id,
            'school_id' => auth()->user()->school_id,
            'request_date' => now(),
            'status' => 'requested'
        ]);

        return back()->with('success','Request sent');
    }
    // public function requestAdmin(Book $book)
    // {
    //     if ($book->stock <= 0) {
    //         return back()->with('error','Book unavailable');
    //     }

    //     Borrowings::create([
    //         'borrower_id' => auth()->id(),
    //         'book_id' => $book->id,
    //         'school_id' => auth()->user()->school_id,
    //         'request_date' => now(),
    //         'status' => 'pending'
    //     ]);

    //     return back()->with('success','Request sent');
    // }

    public function cancel($id)
    {
        $borrow = Borrowings::findOrFail($id);

        if($borrow->borrower_id != auth()->id()){
            abort(403);
        }

        if($borrow->status != 'requested'){
            return back()->with('error','Cannot cancel this request');
        }

        $borrow->delete();

        return redirect()->route('borrowed.index')->with('success','Request cancelled');
    }
    public function approve(Request $request, Borrowings $borrowing)
    {
        $this->authorizeBorrowing($borrowing);
    
        $request->validate([
            'due_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
        ]);
    
        $borrowing->update([
            'status' => 'approved',
            'due_date' => $request->due_date,
            'approved_at' => now(),
            'pickup_expired_at' => now()->addHours(12),
        ]);
    
        $borrowing->load('user', 'book');
    
    
        Mail::to($borrowing->user->email)
            ->send(new BorrowApprovedMail($borrowing));
            
        return back()->with('success', 'Borrow request approved successfully.');
    }

    public function reject(Borrowings $borrowing)
    {
        $this->authorizeBorrowing($borrowing);
    
        $borrowing->update([
            'status' => 'rejected',
        ]);
    
        $borrowing->load('user', 'book');
    
        Mail::to($borrowing->user->email)
            ->send(new BorrowRejectedMail($borrowing));
    
        return back()->with('success', 'Borrow request rejected successfully.');
    }
    
    public function markBorrowed(Borrowings $borrowing)
    {
        $this->authorizeBorrowing($borrowing);
    
        $borrowing->update([
    
            'status' => 'borrowed',
    
            'borrow_date' => now(),
    
        ]);
    
        $borrowing->book->decrement('stock');
    
        return back()->with('success','Book has been borrowed.');
    }


    public function return(Borrowings $borrowing)
    {
        $this->authorizeBorrowing($borrowing);

        $borrowing->update([
    
            'status'=>'returned',
    
            'return_date'=>now(),
    
        ]);
    
        $borrowing->book->increment('stock');
    
        return back()->with('success','Book returned.');
    }
    
    private function authorizeBorrowing($borrowing)
    {
        if ($borrowing->school_id !== auth()->user()->school_id) {
            abort(403);
        }
    }   
}