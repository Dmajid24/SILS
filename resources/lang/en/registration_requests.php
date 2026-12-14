<?php

return [
    'header'=> 'Smart Integrated Library System',
    'sub_header'=>'Create Account',
    'sub_title' => 'Request access to the library system',
    'notes' => 'Your email will be verified using an OTP. After that, your registration request must be approved by the administrator before you can sign in.',
    'identity_number' => 'Identity Number',
    'name' => 'Full Name',
    'first_name' => 'First Name',
    'last_name' => 'Last Name',
    'role' => 'Role',
    'email_verification' => 'Email Verification',
    'role' => 'Role',
    'roles' => [
        'student'=>'Student',
        'lecturer' => 'Lecturer',
        'staff'=> 'Staff',
    ],
    'students'=>[
        'nim'=>'NIM',
        'major'=>'Major',
        'faculty'=>'Faculty',
    ],
    'lecturers'=>[
        'nip'=>'NIP',
        'degree'=>'Degree',
        'department'=>'Department',
    ],
    'staffs'=>[
        'employee_id'=>'Employee ID',
        'job_position'=>'Job Position',
        'department'=>'Department',
    ],
    'verified' => 'Verified',
    'not_verified' => 'Not Verified',

    'approve' => 'Approve',
    'reject' => 'Reject',
    'view' => 'View',

    'empty' => 'No registration requests found.',

    'table' => [
        'user' => 'User',
        'identity_number' => 'Identity Number',
        'email_verification' => 'Email Verification',
        'action' => 'Action',
    ],
    'title' => 'Registration Request',
    'subtitle' => 'Review registration request before approving.',
    'back' => 'Back',
    'registered_at' => 'Registered At',
    'status' => 'Status',
    'assign_role' => 'Assign Role',
    'rejection_reason' => 'Rejection Reason',
    'errors' => [

        'email_exists'    => 'This email is already registered.',
        'nim_exists'      => 'This Student ID (NIM) is already registered.',
        'nip_exists'      => 'This Lecturer ID (NIP) is already registered.',
        'employee_exists' => 'This Employee ID is already registered.',
    
    ],
    'roles' =>[
        'student' => 'Student',
        'lecturer' => 'Lecturer',
        'staff' => 'Staff',
    ],
    'registration_information' => 'Registration Information',
    'approved_success' => 'Approved Success',
    'role' => 'Role',
    
    'roles' => [
        'student' => 'Student',
        'lecturer' => 'Lecturer',
        'staff' => 'Staff',
    ],
    
    'rejected_success' => 'Registration rejected successfully.',

    'email' => [
    
        'rejected_subject' => 'Registration Request Rejected',
    
        'rejected_title' => 'Registration Rejected',
    
        'hello' => 'Hello',
    
        'rejected_message' =>
            'Unfortunately your registration request has been rejected.',
    
        'try_again' =>
            'Please correct your information and register again.',
          'approved_subject' => 'Registration Approved',

        'approved_title' => 'Registration Approved',
    
        'greeting' => 'Hello',
    
        'approved_message' =>
            'Your registration has been approved by the administrator. You can now log in to the Library System.',
    
        'login_button' => 'Login',
    
        'thank_you' => 'Thank you for using Library System.',
    
    ],

];