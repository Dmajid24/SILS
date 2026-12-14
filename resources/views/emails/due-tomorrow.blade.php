<div style="font-family:Arial,sans-serif">

    <h2>Hello {{ $borrowing->user->first_name }},</h2>
    
    <p>
        This is a friendly reminder that your borrowed book is due tomorrow.
    </p>
    
    <hr>
    
    <p>
        <b>Book :</b>
        {{ $borrowing->book->title }}
    </p>
    
    <p>
        <b>Author :</b>
        {{ $borrowing->book->author }}
    </p>
    
    <p>
        <b>Due Date :</b>
        {{ $borrowing->due_date->format('d F Y') }}
    </p>
    
    <br>
        
        <div style="padding:15px;background:#FEF3C7;border-left:4px solid orange">
        
            Please return the book on time to avoid penalties.
        
        </div>
    
    <br>
    
        Thanks,
    
    <br>
    
        Smart Integrated Library System

</div>