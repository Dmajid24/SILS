<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Verify Email - {{ $school->name ?? 'Library System' }}</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-100 via-white to-pink-100 flex items-center justify-center relative overflow-hidden px-4">

    {{-- BACKGROUND --}}
    <div class="absolute top-0 left-0 w-56 h-56 bg-indigo-300 rounded-full blur-3xl opacity-30"></div>
    <div class="absolute bottom-0 right-0 w-56 h-56 bg-pink-300 rounded-full blur-3xl opacity-30"></div>

    <div class="w-full max-w-md relative z-10">

        {{-- LOGO --}}
        <div class="text-center mb-8">

            @if($school && $school->logo)
                <div class="bg-white p-3 rounded-2xl shadow inline-block mb-4">
                    <img src="{{ asset('storage/'.$school->logo) }}"
                         class="w-16 h-16 object-contain">
                </div>
            @endif

            <h1 class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                {{ $school->name ?? 'Library System' }}
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Smart Integrated Library System
            </p>

        </div>

        {{-- CARD --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl p-8">

            <h2 class="text-2xl font-bold text-center mb-2">
                Verify Email
            </h2>

            <p class="text-gray-500 text-center text-sm mb-6">
                Enter the 6-digit verification code sent to
                <br>
                <strong>{{ $registration->email }}</strong>
            </p>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 rounded-xl p-3 mb-4 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('register.verify.store',$registration->id) }}">

                @csrf

                <input
                    type="text"
                    name="otp"
                    maxlength="6"
                    autocomplete="one-time-code"
                    placeholder="Enter OTP"
                    class="w-full text-center tracking-[10px]
                           border rounded-xl px-4 py-4
                           text-2xl
                           focus:ring-2 focus:ring-indigo-500"
                    required>

                <button
                    class="mt-6 w-full bg-gradient-to-r from-indigo-600 to-purple-600
                           text-white rounded-xl py-3 font-semibold">

                    Verify

                </button>

            </form>

            <form method="POST"
                  action="{{ route('register.resend',$registration->id) }}"
                  class="mt-4">

                @csrf

                <button
                    class="w-full border rounded-xl py-3 hover:bg-gray-50">

                    Resend Code

                </button>

            </form>

        </div>

    </div>

</body>

</html>