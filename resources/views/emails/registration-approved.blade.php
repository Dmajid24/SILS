<!DOCTYPE html>
<html>

    <head>
    
        <meta charset="UTF-8">
        
        <style>
        
        body{
            font-family:Arial,sans-serif;
            background:#f5f7fb;
            padding:40px;
        }
        
        .card{
        
            max-width:650px;
            margin:auto;
            background:#fff;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        
        }
        
        .header{
        
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
            color:#fff;
            text-align:center;
            padding:35px;
        
        }
        
        .content{
        
            padding:40px;
        
        }
        
        .button{
        
            display:inline-block;
            margin-top:30px;
            padding:14px 28px;
            background:#4f46e5;
            color:white !important;
            text-decoration:none;
            border-radius:10px;
        
        }
        
        .footer{
        
            text-align:center;
            color:#999;
            font-size:12px;
            padding:25px;
        
        }
        
        </style>
    
    </head>
    
    <body>
    
        <div class="card">
        
            <div class="header">
            
                <h1>🎉 {{ __('registration_requests.email.approved_title') }}</h1>
                
            </div>
            
            <div class="content">
            
                <p>
                
                    {{ __('registration_requests.email.greeting') }}
                
                    <strong>
                    
                        {{ $user->first_name }}
                    
                    </strong>,
                
                </p>
                
                <p>
                
                    {{ __('registration_requests.email.approved_message') }}
                
                </p>
                
                <p>
                
                    <strong>Email</strong><br>
                    
                    {{ $user->email }}
                
                </p>
                
                <p>
                
                    <strong>{{ __('registration_requests.role') }}</strong><br>
                    
                    {{ ucfirst($user->role) }}
                
                </p>
                
                <a
                href="{{ route('login') }}"
                class="button">
                
                    {{ __('registration_requests.email.login_button') }}
                
                </a>
                
                <p style="margin-top:35px">
                
                    {{ __('registration_requests.email.thank_you') }}
                
                </p>
            
            </div>
            
            <div class="footer">
            
                © {{ date('Y') }} Library System
            
            </div>
        
        </div>
    
    </body>

</html>