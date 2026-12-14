<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Waiting Approval - {{ $school->name ?? 'Library System' }}</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-100 via-white to-pink-100 flex items-center justify-center relative overflow-hidden px-4">

<div class="absolute top-0 left-0 w-56 h-56 bg-indigo-300 rounded-full blur-3xl opacity-30"></div>
<div class="absolute bottom-0 right-0 w-56 h-56 bg-pink-300 rounded-full blur-3xl opacity-30"></div>

<div class="w-full max-w-md relative z-10">

    {{-- Logo --}}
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

        <p class="text-gray-500 text-sm">
            Smart Integrated Library System
        </p>

    </div>

    {{-- Card --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl p-8">

        <div class="text-center">

            <div class="text-6xl mb-5">
                ⏳
            </div>

            <h2 class="text-2xl font-bold mb-3">

                Registration Submitted

            </h2>

            <p class="text-gray-600 leading-relaxed">

                Your email has been successfully verified.

                <br><br>

                Your registration request is currently being reviewed by the library administrator.

                <br><br>

                You will be able to sign in once your account has been approved.

            </p>

            <a href="{{ route('login') }}"
               class="mt-8 inline-block bg-gradient-to-r from-indigo-600 to-purple-600
                      text-white px-8 py-3 rounded-xl font-semibold">

                Back to Login

            </a>

        </div>

    </div>

</div>

</body>
</html>