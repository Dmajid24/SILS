<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
    </head>
    <body style="font-family:Arial,sans-serif;line-height:1.7">
    
        <h2>{{ __('registration_requests.email.rejected_title') }}</h2>
    
        <p>
            {{ __('registration_requests.email.hello') }}
            <strong>{{ $registration->first_name }}</strong>,
        </p>
    
        <p>
            {{ __('registration_requests.email.rejected_message') }}
        </p>
    
        <p>
            <strong>{{ __('registration_requests.rejection_reason') }}</strong>
        </p>
        
        <div style="padding:15px;background:#f5f5f5;border-left:4px solid #ef4444">
            {{ $reason }}
        </div>
    
        <p style="margin-top:25px">
            {{ __('registration_requests.email.try_again') }}
        </p>
    
    </body>
</html>