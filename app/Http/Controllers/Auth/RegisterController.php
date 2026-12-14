<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RegistrationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationOtpMail;
use App\Models\school;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\LecturerProfile;
use App\Models\StaffProfile;
use Illuminate\Support\Facades\DB;


class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Store a new registration request.
     */
    public function store(Request $request)
    {
        $school = School::firstOrFail();
        $validated = $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:255',
            ],
            'last_name' => [
                'required',
                'string',
                'max:255',
            ],

            'role' => [
                'required',
                Rule::in(['student','lecturer','staff']),
            ],
            'nim' => [
                Rule::requiredIf($request->role == 'student'),
                'nullable',
                'string',
                'max:20',
                Rule::unique('registration_requests'),
            ],
            'major' => [
                Rule::requiredIf($request->role == 'student'),
                'nullable',
                'string',
            ],
            'faculty' => [
                Rule::requiredIf($request->role == 'student'),
                'nullable',
                'string',
            ],
            'nip' => [
                Rule::requiredIf($request->role == 'lecturer'),
                'nullable',
                'string',
                'max:20',
                Rule::unique('registration_requests'),
            ],
            'degree' => [
                Rule::requiredIf($request->role == 'lecturer'),
                'nullable',
                'string',
            ],
            'department' => [
                Rule::requiredIf($request->role == 'lecturer' || $request->role == 'staff'),
                'nullable',
                'string',
            ],
            'employee_id' => [
                Rule::requiredIf($request->role == 'staff'),
                'nullable',
                'string',
                'max:20',
                Rule::unique('registration_requests'),
            ],
            'job_position' => [
                Rule::requiredIf($request->role == 'staff'),
                'nullable',
                'string',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('registration_requests', 'email'),
                Rule::unique('users', 'email'),
            ],

            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ]);
        
                /*
        |--------------------------------------------------------------------------
        | Duplicate Validation
        |--------------------------------------------------------------------------
        */
        
        if (
            User::where('email', $validated['email'])->exists() ||
            RegistrationRequest::where('email', $validated['email'])
                ->where('status', 'pending')
                ->exists()
        ) {
        
            return back()
                ->withInput()
                ->withErrors([
                    'email' => __('registration_requests.errors.email_exists')
                ]);
        
        }
        
        switch ($validated['role']) {
        
            case 'student':
        
                if (
                    StudentProfile::where('school_id', $school->id)
                        ->where('nim', $validated['nim'])
                        ->exists()
                    ||
                    RegistrationRequest::where('school_id', $school->id)
                        ->where('status', 'pending')
                        ->where('nim', $validated['nim'])
                        ->exists()
                ) {
        
                    return back()
                        ->withInput()
                        ->withErrors([
                            'nim' => __('registration_requests.errors.nim_exists')
                        ]);
        
                }
        
            break;
        
            case 'lecturer':
        
                if (
                    LecturerProfile::where('school_id', $school->id)
                        ->where('nip', $validated['nip'])
                        ->exists()
                    ||
                    RegistrationRequest::where('school_id', $school->id)
                        ->where('status', 'pending')
                        ->where('nip', $validated['nip'])
                        ->exists()
                ) {
        
                    return back()
                        ->withInput()
                        ->withErrors([
                            'nip' => __('registration_requests.errors.nip_exists')
                        ]);
        
                }
        
            break;
        
            case 'staff':
        
                if (
                    StaffProfile::where('school_id', $school->id)
                        ->where('employee_id', $validated['employee_id'])
                        ->exists()
                    ||
                    RegistrationRequest::where('school_id', $school->id)
                        ->where('status', 'pending')
                        ->where('employee_id', $validated['employee_id'])
                        ->exists()
                ) {
        
                    return back()
                        ->withInput()
                        ->withErrors([
                            'employee_id' => __('registration_requests.errors.employee_exists')
                        ]);
        
                }
        
            break;
        
        }

        
        $registration = RegistrationRequest::create([
            'school_id' => $school->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            
            'nim' => $validated['nim'] ?? null,
            'major' => $validated['major'] ?? null,
            'faculty' => $validated['faculty'] ?? null,
        
            'nip' => $validated['nip'] ?? null,
            'degree' => $validated['degree'] ?? null,
            'department' => $validated['department'] ?? null,
        
            'employee_id' => $validated['employee_id'] ?? null,
            'job_position' => $validated['job_position'] ?? null,

            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'status' => 'pending',
        ]);
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $registration->update([
            'otp' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);
        
        Mail::to($registration->email)
            ->send(new RegistrationOtpMail($registration, $otp));

        return redirect()->route('register.verify', $registration->id);
    }

    /**
     * Show OTP verification page.
     */
    public function showVerifyForm(string $id)
    {
        $registration = RegistrationRequest::findOrFail($id);
    
        $school = School::first();
    
        return view('auth.verify-registration', compact('registration', 'school'));
    }

    /**
     * Verify OTP.
     */
    public function verifyOtp(Request $request, string $id)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);
    
        $registration = RegistrationRequest::findOrFail($id);
    
        // Sudah diverifikasi sebelumnya
        if ($registration->email_verified_at) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'This email has already been verified.',
                ]);
        }
    
        // OTP belum dibuat
        if (empty($registration->otp)) {
            return back()->withErrors([
                'otp' => 'Verification code is invalid.',
            ]);
        }
    
        // OTP sudah kedaluwarsa
        if (
            !$registration->otp_expires_at ||
            now()->greaterThan($registration->otp_expires_at)
        ) {
            return back()->withErrors([
                'otp' => 'The verification code has expired. Please request a new code.',
            ]);
        }
    
        // Cek OTP
        if (!Hash::check($request->otp, $registration->otp)) {
            return back()->withErrors([
                'otp' => 'Invalid verification code.',
            ]);
        }
    
        // Verifikasi berhasil
        $registration->update([
            'email_verified_at' => now(),
            'otp' => null,
            'otp_expires_at' => null,
            'status' => 'pending',
        ]);
    
        return redirect()->route('register.waiting');
    }
    
    /**
     * Resend OTP.
     */
    public function resendOtp(string $id)
    {
        $registration = RegistrationRequest::findOrFail($id);
    
        if ($registration->email_verified_at) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'This email has already been verified.'
                ]);
        }
    
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    
        $registration->update([
            'otp' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);
    
        Mail::to($registration->email)
            ->send(new RegistrationOtpMail($registration, $otp));
    
        return back()->with('success', 'A new verification code has been sent to your email.');
    }

    /**
     * Waiting approval page.
     */
    public function waitingApproval()
    {
        $school = School::first();
    
        return view('auth.waiting-approval', compact('school'));
    }
}