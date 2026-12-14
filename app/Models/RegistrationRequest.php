<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RegistrationRequest extends Model
{
   

    protected $table = 'registration_requests';
    


    protected $fillable = [
        'school_id',
        'first_name',
        'last_name',
    
        'email',
        'password',
    
        'role',
    
        'nim',
        'major',
        'faculty',
    
        'nip',
        'degree',
        'department',
    
        'employee_id',
        'job_position',
    
        'otp',
        'otp_expires_at',
        'email_verified_at',
    
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'approved_at' => 'datetime',
    ];
}