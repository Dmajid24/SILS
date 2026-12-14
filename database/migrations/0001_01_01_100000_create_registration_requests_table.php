<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_requests', function (Blueprint $table) {

            $table->id();

            $table->string('first_name');
            $table->string('last_name')->nullable();

            $table->string('email')->unique();
            $table->string('password');

            $table->enum('role', [
                'student',
                'lecturer',
                'staff'
            ]);

            // Student
            $table->string('nim')->nullable()->unique();
            $table->string('major')->nullable();
            $table->string('faculty')->nullable();

            // Lecturer
            $table->string('nip')->nullable()->unique();
            $table->string('degree')->nullable();
            $table->string('department')->nullable();

            // Staff
            $table->string('employee_id')->nullable()->unique();
            $table->string('job_position')->nullable();

            $table->string('otp')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->foreignUuid('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_requests');
    }
};