@extends('layouts.library')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.users.index',['tab'=>'requests']) }}"
           class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
            ← {{ __('registration_requests.back') }}
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-2">
            {{ __('registration_requests.title') }}
        </h1>

        <p class="text-gray-500">
            {{ __('registration_requests.subtitle') }}
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">

            <div class="w-20 h-20 rounded-full
                bg-gradient-to-br from-indigo-500 to-purple-600
                flex items-center justify-center
                shadow-lg shrink-0">
    
                <span class="text-3xl font-bold text-white">
                    {{ strtoupper(substr($registrationRequest->first_name,0,1)) }}
                </span>
            
            </div>

            <div class="flex-1 grid md:grid-cols-2 gap-6">

                <div>
                    <label class="text-xs uppercase tracking-wider text-gray-400">
                        {{ __('registration_requests.name') }}
                    </label>
                    <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3 font-medium">
                        {{ $registrationRequest->first_name }} {{ $registrationRequest->last_name }}
                    </div>
                </div>

                <div>
                    <label class="text-xs uppercase tracking-wider text-gray-400">
                        Email
                    </label>
                    <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                        {{ $registrationRequest->email }}
                    </div>
                </div>

                <div>
                    <label class="text-xs uppercase tracking-wider text-gray-400">
                        {{ __('registration_requests.identity_number') }}
                    </label>
                    <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                        <td class="px-6 py-4">

                            @if($registrationRequest->role == 'student')
                                {{ $registrationRequest->nim }}
                        
                            @elseif($registrationRequest->role == 'lecturer')
                                {{ $registrationRequest->nip }}
                        
                            @elseif($registrationRequest->role == 'staff')
                                {{ $registrationRequest->employee_id }}
                        
                            @endif
                        
                        </td>
                    </div>
                </div>

                <div>
                    <label class="text-xs uppercase tracking-wider text-gray-400">
                        {{ __('registration_requests.registered_at') }}
                    </label>
                    <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                        {{ $registrationRequest->created_at->format('d M Y H:i') }}
                    </div>
                </div>

                <div>
                    <label class="text-xs uppercase tracking-wider text-gray-400">
                        {{ __('registration_requests.email_verification') }}
                    </label>
                    <div class="mt-2">
                        @if($registrationRequest->email_verified_at)
                            <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold">
                                ✓ {{ __('registration_requests.verified') }}
                            </span>
                        @else
                            <span class="px-4 py-2 rounded-full bg-red-100 text-red-700 font-semibold">
                                ✕ {{ __('registration_requests.not_verified') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="text-xs uppercase tracking-wider text-gray-400">
                        {{ __('registration_requests.status') }}
                    </label>
                    <div class="mt-2">
                        <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                            {{ ucfirst($registrationRequest->status) }}
                        </span>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="grid lg:grid-cols-2 gap-6 mt-8">

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">

            <h2 class="text-xl font-bold text-gray-800 mb-6">
                {{ __('registration_requests.registration_information') }}
            </h2>
        
            {{-- ROLE --}}
            <div class="mb-6">
        
                <label class="text-xs uppercase tracking-wider text-gray-400">
                    {{ __('registration_requests.role') }}
                </label>
        
                <div class="mt-2">
        
                    @if($registrationRequest->role == 'student')
        
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 font-semibold">
                            🎓 {{ __('registration_requests.roles.student') }}
                        </span>
        
                    @elseif($registrationRequest->role == 'lecturer')
        
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 text-purple-700 font-semibold">
                            👨‍🏫 {{ __('registration_requests.roles.lecturer') }}
                        </span>
        
                    @elseif($registrationRequest->role == 'staff')
        
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold">
                            💼 {{ __('registration_requests.roles.staff') }}
                        </span>
        
                    @endif
        
                </div>
        
            </div>
        
        
            {{-- ROLE INFORMATION --}}
        
            <div class="space-y-5">
        
                @if($registrationRequest->role == 'student')
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.students.nim') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3 font-medium">
                            {{ $registrationRequest->nim }}
                        </div>
        
                    </div>
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.students.major') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->major }}
                        </div>
        
                    </div>
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.students.faculty') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->faculty }}
                        </div>
        
                    </div>
        
                @elseif($registrationRequest->role == 'lecturer')
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.lecturers.nip') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->nip }}
                        </div>
        
                    </div>
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.lecturers.degree') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->degree }}
                        </div>
        
                    </div>
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.lecturers.department') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->department }}
                        </div>
        
                    </div>
        
                @elseif($registrationRequest->role == 'staff')
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.staffs.employee_id') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->employee_id }}
                        </div>
        
                    </div>
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.staffs.job_position') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->job_position }}
                        </div>
        
                    </div>
        
                    <div>
        
                        <label class="text-xs uppercase tracking-wider text-gray-400">
                            {{ __('registration_requests.staffs.department') }}
                        </label>
        
                        <div class="mt-2 bg-gray-50 rounded-xl px-4 py-3">
                            {{ $registrationRequest->department }}
                        </div>
        
                    </div>
        
                @endif
        
            </div>

    <form
        method="POST"
        action="{{ route('admin.users.registration.approve',$registrationRequest->id) }}"
        class="mt-8">

        @csrf

        <button
            type="submit"
            class="w-full py-3 rounded-xl bg-gradient-to-r
                   from-indigo-600 to-purple-600
                   text-white font-semibold shadow-lg
                   hover:scale-[1.02] transition">

            {{ __('registration_requests.approve') }}

        </button>

    </form>

</div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">

            <h2 class="text-xl font-bold text-gray-800 mb-6">
                {{ __('registration_requests.reject') }}
            </h2>

            <form method="POST"
                  action="{{ route('admin.users.registration.reject',$registrationRequest->id) }}">

                @csrf

                <label class="text-sm font-medium text-gray-700">
                    {{ __('registration_requests.rejection_reason') }}
                </label>

                <textarea
                    name="reason"
                    rows="6"
                    class="mt-2 w-full rounded-xl border-gray-300
                           focus:ring-2 focus:ring-red-500
                           focus:border-red-500"
                    placeholder="{{ __('registration_requests.rejection_reason') }}"></textarea>

                <button
                    type="submit"
                    class="w-full mt-8 py-3 rounded-xl
                           bg-red-600 hover:bg-red-700
                           text-white font-semibold transition">

                    {{ __('registration_requests.reject') }}

                </button>

            </form>

        </div>

    </div>

</div>
@endsection