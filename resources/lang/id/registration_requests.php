<?php

return [
    'header' => 'Smart Integrated Library System',
    'sub_header' => 'Buat Akun',
    'sub_title' => 'Ajukan permohonan akses ke sistem perpustakaan.',
    'notes'=>'Email Anda akan diverifikasi menggunakan OTP. Setelah itu, permintaan pendaftaran Anda harus disetujui oleh administrator sebelum Anda dapat masuk.',
    'identity_number' => 'Nomor Identitas',
    'name' => 'Nama Lengkap',
    'email_verification' => 'Verifikasi Email',
    
    'first_name' => 'Nama Depan',
    'last_name' => 'Nama Belakang',
    
    'students'=>[
        'nim'=>'NIM',
        'major'=>'Jurusan',
        'faculty'=>'Fakultas',
    ],
    'lecturers'=>[
        'nip'=>'NIP',
        'degree'=>'Gelar',
        'department'=>'Departemen',
    ],
    'staffs'=>[
        'employee_id'=>'ID Pegawai',
        'job_position'=>'Jabatan',
        'department'=>'Departemen',
    ],
    'verified' => 'Terverifikasi',
    'not_verified' => 'Belum Verifikasi',

    'approve' => 'Setujui',
    'reject' => 'Tolak',
    'view' => 'Lihat',
    'approved_success' => 'Persetujuan Berhasil',
    'empty' => 'Belum ada permintaan registrasi.',
    'errors' => [

        'email_exists'    => 'Email tersebut sudah terdaftar.',
        'nim_exists'      => 'NIM tersebut sudah terdaftar.',
        'nip_exists'      => 'NIP tersebut sudah terdaftar.',
        'employee_exists' => 'ID Pegawai tersebut sudah terdaftar.',
    
    ],
    'errors' => [

        'email_exists' => 'Email sudah terdaftar.',
    
        'nim_exists' => 'NIM sudah digunakan.',
    
        'nip_exists' => 'NIP sudah digunakan.',
    
        'employee_exists' => 'ID Pegawai sudah digunakan.',
    
    ],
    'table' => [
        'user' => 'Pengguna',
        'identity_number' => 'Nomor Identitas',
        'email_verification' => 'Verifikasi Email',
        'action' => 'Aksi',
    ],
    'title' => 'Permintaan Registrasi',
    'subtitle' => 'Tinjau data pendaftar sebelum menyetujui akun.',
    'back' => 'Kembali',
    'registered_at' => 'Tanggal Registrasi',
    'status' => 'Status',
    'assign_role' => 'Pilih Role',
    'rejection_reason' => 'Alasan Penolakan',
    
    'roles' =>[
        'student' => 'Siswa',
        'lecturer' => 'Pengajar',
        'staff' => 'Staf',
    ],
        'registration_information' => 'Informasi Registrasi',
    'rejected_success' => 'Permintaan registrasi berhasil ditolak.',

    'email' => [
    
        'rejected_subject' => 'Registrasi Ditolak',
    
        'rejected_title' => 'Registrasi Ditolak',
    
        'hello' => 'Halo',
    
        'rejected_message' =>
            'Mohon maaf, permintaan registrasi Anda ditolak.',
    
        'try_again' =>
            'Silakan perbaiki data Anda lalu lakukan registrasi kembali.',
        'approved_subject' => 'Registrasi Disetujui',

        'approved_title' => 'Registrasi Berhasil Disetujui',
    
        'greeting' => 'Halo',
    
        'approved_message' =>
            'Akun Anda telah disetujui oleh administrator. Sekarang Anda dapat masuk ke Library System.',
    
        'login_button' => 'Masuk ke Sistem',
    
        'thank_you' => 'Terima kasih telah menggunakan Library System.',
    
    ],

    'role' => 'Peran',
    
    'roles' => [
        'student' => 'Mahasiswa',
        'lecturer' => 'Dosen',
        'staff' => 'Staf',
    ],
];