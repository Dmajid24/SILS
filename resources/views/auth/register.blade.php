<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register - {{ $school->name ?? 'Library System' }}</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-100  via-white to-pink-100 relative overflow-x-hidden overflow-y-auto px-4 py-8">
    <div class="w-full min-h-screen flex items-center justify-center relative">
        <div class="w-full max-w-md relative z-10">

            {{-- BACKGROUND DECOR --}}
            <div class="absolute top-0 left-0 w-56 h-56 sm:w-72 sm:h-72 bg-indigo-300 rounded-full blur-3xl opacity-30"></div>
        
            <div class="absolute bottom-0 right-0 w-56 h-56 sm:w-72 sm:h-72 bg-pink-300 rounded-full blur-3xl opacity-30"></div>
        
            <div class="w-full max-w-md relative z-10">
        
                {{-- LOGO --}}
                <div class="text-center mb-6 sm:mb-8">
        
                    @if($school && $school->logo)
                        <div class="bg-white p-3 rounded-2xl shadow inline-block mb-4">
                            <img src="{{ asset('storage/'.$school->logo) }}"
                                 class="w-14 h-14 sm:w-16 sm:h-16 object-contain">
                        </div>
                    @endif
        
                    <h1 class="text-lg sm:text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent leading-tight">
                        {{ $school->name ?? 'Library System' }}
                    </h1>
        
                    <p class="text-gray-500 text-xs sm:text-sm mt-1">
                        {{__('registration_requests.header') }}
                    </p>
        
                </div>
        
                {{-- CARD --}}
                <div class="bg-white/80 backdrop-blur-xl border border-white/40 rounded-3xl shadow-2xl p-6 sm:p-8">
        
                    <h2 class="text-xl sm:text-2xl font-bold text-center text-gray-800 mb-2">
                         {{__('registration_requests.sub_header') }}
                    </h2>
        
                    <p class="text-gray-500 text-center mb-6 text-sm">
                        {{__('registration_requests.sub_title') }} 
                    </p>
        
                    {{-- Success --}}
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-xl text-sm">
                            {{ session('success') }}
                        </div>
                    @endif
        
                    {{-- Error --}}
                    @if ($errors->any())

                        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4">
                        
                            <div class="flex items-center gap-2 text-red-700 font-semibold">
                        
                                <span>⚠️</span>
                        
                                <span>{{ __('validation.failed') }}</span>
                        
                            </div>
                        
                            <ul class="mt-2 ml-6 list-disc text-sm text-red-600 space-y-1">
                        
                                @foreach($errors->all() as $error)
                        
                                    <li>{{ $error }}</li>
                        
                                @endforeach
                        
                            </ul>
                        
                        </div>
                    
                    @endif
        
                
        
                    {{-- FORM --}}
                    <form method="POST"
                          action="{{ route('register.store') }}"
                          class="space-y-4">
        
                        @csrf
        
                        
                        {{-- FIRST & LAST NAME --}}
                        <div class="grid md:grid-cols-2 gap-4">
                        
                            <div>
                                <input
                                    type="text"
                                    name="first_name"
                                    value="{{ old('first_name') }}"
                                    placeholder="{{ __('registration_requests.first_name') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400
                                           bg-white transition"
                                    required>
                                @error('first_name')

                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                            
                                @enderror
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="last_name"
                                    value="{{ old('last_name') }}"
                                    placeholder="{{ __('registration_requests.last_name') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400
                                           bg-white transition">
                                           
                                     @error('last_name')

                                        <p class="mt-2 text-sm text-red-600">
                                            {{ $message }}
                                
                                        </p>
                                
                                    @enderror
                            </div>
                            
                            
                        
                        </div>
                        {{-- ROLE --}}
                        <div>
                        
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ __('registration_requests.role') }}
                            </label>
                        
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        
                                <label class="cursor-pointer " >

                                    <input
                                        type="radio"
                                        name="role"
                                        value="student"
                                        class="hidden peer"
                                        {{ old('role','student') == 'student' ? 'checked' : '' }}>
                                
                                    <div id="student-card"
                                        class="relative border-2 border-gray-200 rounded-2xl p-5 text-center
                                               transition-all duration-200
                                               hover:border-indigo-300 hover:shadow-md">
                                
                                        <div id="student-check"
                                            class="absolute top-3 right-3 hidden
                                                    w-6 h-6 rounded-full
                                                   bg-indigo-600 text-white
                                                   items-center justify-center text-xs">
                                
                                            ✓
                                
                                        </div>
                                
                                        <div class="text-4xl">
                                            🎓
                                        </div>
                                
                                        <div class="mt-3 font-bold">
                                            {{ __('registration_requests.roles.student') }}
                                        </div>
                                
                                    </div>
                                
                                </label>
                        
                                <label class="cursor-pointer">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="lecturer"
                                        class="hidden peer"
                                        {{ old('role') == 'lecturer' ? 'checked' : '' }}>
                                
                                    <div  id="lecturer-card"
                                        class="relative border-2 border-gray-200 rounded-2xl p-5 text-center
                                               transition-all duration-200
                                               hover:border-indigo-300 hover:shadow-md">
                                
                                        <div id="lecturer-check"
                                            class="absolute top-3 right-3 hidden
                                                   w-6 h-6 rounded-full
                                                   bg-indigo-600 text-white
                                                   items-center justify-center text-xs">
                                
                                            ✓
                                
                                        </div>
                                
                                        <div class="text-4xl">
                                            👨‍🏫
                                        </div>
                                
                                        <div class="mt-3 font-bold">
                                            {{ __('registration_requests.roles.lecturer') }}
                                        </div>
                                
                                    </div>
                                
                                </label>
                        
                                <label class="cursor-pointer" >

                                    <input
                                        type="radio"
                                        name="role"
                                        value="staff"
                                        class="hidden peer"
                                        {{ old('role') == 'staff' ? 'checked' : '' }}>
                                
                                    <div id="staff-card"
                                        class="relative border-2 border-gray-200 rounded-2xl p-5 text-center
                                               transition-all duration-200
                                               hover:border-indigo-300 hover:shadow-md">
                                
                                        <div id="staff-check"
                                            class="absolute top-3 right-3 hidden
                                                    w-6 h-6 rounded-full
                                                   bg-indigo-600 text-white
                                                   items-center justify-center text-xs">
                                
                                            ✓
                                
                                        </div>
                                
                                        <div class="text-4xl">
                                            💼
                                        </div>
                                
                                        <div class="mt-3 font-bold">
                                            {{ __('registration_requests.roles.staff') }}
                                        </div>
                                
                                    </div>
                                
                                </label>
                        
                            </div>
                        
                        </div>
                        
                        {{-- ================= STUDENT ================= --}}
                        <div id="student-fields" class="space-y-4">
                        
                            <div>
                                <input
                                    type="text"
                                    name="nim"
                                    value="{{ old('nim') }}"
                                    placeholder="{{ __('registration_requests.students.nim') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                                    @error('nim')

                                        <p class="mt-2 text-sm text-red-600">
                                
                                            {{ $message }}
                                
                                        </p>
                                
                                    @enderror
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="major"
                                    value="{{ old('major') }}"
                                    placeholder="{{ __('registration_requests.students.major') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="faculty"
                                    value="{{ old('faculty') }}"
                                    placeholder="{{ __('registration_requests.students.faculty') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                            </div>

                        </div>
                        {{-- ================= LECTURER ================= --}}
                        <div id="lecturer-fields" class="space-y-4 hidden">
                        
                            <div>
                                <input
                                    type="text"
                                    name="nip"
                                    value="{{ old('nip') }}"
                                    placeholder="{{ __('registration_requests.lecturers.nip') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                                    @error('nip')

                                        <p class="mt-2 text-sm text-red-600">
                                
                                            {{ $message }}
                                
                                        </p>
                                
                                    @enderror
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="degree"
                                    value="{{ old('degree') }}"
                                    placeholder="{{ __('registration_requests.lecturers.degree') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="department"
                                    value="{{ old('department') }}"
                                    placeholder="{{ __('registration_requests.lecturers.department') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                            </div>
                        
                        </div>
                        {{-- ================= STAFF ================= --}}
                        <div id="staff-fields" class="space-y-4 hidden">
                        
                            <div>
                                <input
                                    type="text"
                                    name="employee_id"
                                    value="{{ old('employee_id') }}"
                                    placeholder="{{ __('registration_requests.staffs.employee_id') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                                    @error('employee_id')

                                        <p class="mt-2 text-sm text-red-600">
                                
                                            {{ $message }}
                                
                                        </p>
                                
                                    @enderror
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="job_position"
                                    value="{{ old('job_position') }}"
                                    placeholder="{{ __('registration_requests.staffs.job_position') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                            </div>
                        
                            <div>
                                <input
                                    type="text"
                                    name="department"
                                    value="{{ old('department') }}"
                                    placeholder="{{ __('registration_requests.staffs.department') }}"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3
                                           focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-white">
                            </div>
                        
                        </div>
                        {{-- Email --}}
                        <div>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Email Address"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       focus:outline-none focus:ring-2 focus:ring-indigo-400
                                       bg-white transition text-sm sm:text-base"
                                required>
                                 @error('email')

                                    <p class="mt-2 text-sm text-red-600">
                            
                                        {{ $message }}
                            
                                    </p>
                                @enderror
                        </div>
        
                        {{-- Password --}}
                        <div>
                            <input
                                type="password"
                                name="password"
                                placeholder="Password"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       focus:outline-none focus:ring-2 focus:ring-purple-400
                                       bg-white transition text-sm sm:text-base"
                                required>
                                @error('password')

                                    <p class="mt-2 text-sm text-red-600">
                            
                                        {{ $message }}
                            
                                    </p>
                                @enderror

                        </div>
        
                        {{-- Confirm Password --}}
                        <div>
                            <input
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirm Password"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       focus:outline-none focus:ring-2 focus:ring-purple-400
                                       bg-white transition text-sm sm:text-base"
                                required>
                        </div>
        
                        {{-- REGISTER BUTTON --}}
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600
                                   hover:scale-[1.02] active:scale-100
                                   text-white py-3 rounded-xl font-semibold
                                   shadow-lg transition text-sm sm:text-base">
        
                            Register
        
                        </button>
        
                    </form>
        
                    {{-- LOGIN LINK --}}
                    <div class="text-center mt-5">
        
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-indigo-600 hover:text-purple-600 transition">
        
                            Already have an account? Login
        
                        </a>
        
                    </div>
        
                </div>
        
                {{-- FOOTER --}}
                <p class="text-center text-gray-500 text-[11px] sm:text-xs mt-5 sm:mt-6 px-4 leading-relaxed">
                    Â© {{ date('Y') }} {{ $school->name ?? 'School' }}
                </p>
        
            </div>
        
        </body>
       <script>

            document.addEventListener('DOMContentLoaded', function () {
            
                const studentFields = document.getElementById('student-fields');
                const lecturerFields = document.getElementById('lecturer-fields');
                const staffFields = document.getElementById('staff-fields');
            
                const studentCard = document.getElementById('student-card');
                const lecturerCard = document.getElementById('lecturer-card');
                const staffCard = document.getElementById('staff-card');
            
                const studentCheck = document.getElementById('student-check');
                const lecturerCheck = document.getElementById('lecturer-check');
                const staffCheck = document.getElementById('staff-check');
            
                function resetCards(){
            
                    [studentCard, lecturerCard, staffCard].forEach(card=>{
            
                        card.classList.remove(
                            'border-indigo-600',
                            'bg-indigo-50',
                            'shadow-xl',
                            'scale-105'
                        );
            
                        card.classList.add('border-gray-200');
            
                    });
            
                    [studentCheck, lecturerCheck, staffCheck].forEach(check=>{
            
                        check.classList.add('hidden');
                        check.classList.remove('flex');
            
                    });
            
                }
            
                function hideFields(){
            
                    studentFields.classList.add('hidden');
                    lecturerFields.classList.add('hidden');
                    staffFields.classList.add('hidden');
            
                }
            
                function activate(card, check){
            
                    card.classList.remove('border-gray-200');
            
                    card.classList.add(
                        'border-indigo-600',
                        'bg-indigo-50',
                        'shadow-xl',
                        'scale-105'
                    );
            
                    check.classList.remove('hidden');
                    check.classList.add('flex');
            
                }
            
                function toggleRoleFields(){
            
                    const selected=document.querySelector('input[name="role"]:checked');
            
                    if(!selected) return;
            
                    resetCards();
                    hideFields();
            
                    switch(selected.value){
            
                        case 'student':
            
                            studentFields.classList.remove('hidden');
                            activate(studentCard,studentCheck);
            
                        break;
            
                        case 'lecturer':
            
                            lecturerFields.classList.remove('hidden');
                            activate(lecturerCard,lecturerCheck);
            
                        break;
            
                        case 'staff':
            
                            staffFields.classList.remove('hidden');
                            activate(staffCard,staffCheck);
            
                        break;
            
                    }
            
                }
            
                document.querySelectorAll('input[name="role"]').forEach(function(radio){
            
                    radio.addEventListener('change',toggleRoleFields);
            
                });
            
                toggleRoleFields();
            
            });
            
            </script>
    </div>
</div>
</html>