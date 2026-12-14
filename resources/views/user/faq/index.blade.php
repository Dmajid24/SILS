@extends('layouts.library')

@section('content')
<div class="max-w-7xl mx-auto space-y-10 px-4 md:px-6 py-6">

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 p-8 md:p-10 text-white shadow-xl">
        <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h1 class="text-3xl md:text-5xl font-bold">
                    ❓ {{ __('faq.title') }}
                </h1>

                <p class="mt-3 text-white/80 max-w-2xl">
                    {{ __('faq.subtitle') }}
                </p>
            </div>

            <a href="{{ url()->previous() }}"
               class="px-5 py-3 bg-white text-indigo-700 rounded-2xl font-semibold hover:scale-105 transition">
                ← {{ __('faq.back') }}
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">

        @php
        $faqs = [
            [
                'question' => __('faq.q1'),
                'answer' => __('faq.a1'),
            ],
            [
                'question' => __('faq.q2'),
                'answer' => __('faq.a2'),
            ],
            [
                'question' => __('faq.q3'),
                'answer' => __('faq.a3'),
            ],
            [
                'question' => __('faq.q4'),
                'answer' => __('faq.a4'),
            ],
            [
                'question' => __('faq.q5'),
                'answer' => __('faq.a5'),
            ],
            [
                'question' => __('faq.q6'),
                'answer' => __('faq.a6'),
            ],
            [
                'question' => __('faq.q7'),
                'answer' => __('faq.a7'),
            ],
            [
                'question' => __('faq.q8'),
                'answer' => __('faq.a8'),
            ],
            [
                'question' => __('faq.q9'),
                'answer' => __('faq.a9'),
            ],
            [
                'question' => __('faq.q10'),
                'answer' => __('faq.a10'),
            ],
        ];
        @endphp

        @foreach($faqs as $faq)
        <div x-data="{ open:false }"
             class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 hover:shadow-xl transition">

            <button @click="open=!open"
                    class="w-full flex justify-between items-center gap-4 text-left">

                <span class="font-semibold text-gray-800 text-lg">
                    {{ $faq['question'] }}
                </span>

                <span class="text-indigo-600 text-2xl"
                      x-text="open ? '−' : '+'"></span>
            </button>

            <div x-show="open"
                 x-transition
                 class="mt-4 text-sm text-gray-500 leading-relaxed">

                {{ $faq['answer'] }}
            </div>
        </div>
        @endforeach

    </div>

    <div class="rounded-3xl bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-100 p-8 text-center">
        <h3 class="text-2xl font-bold text-gray-800">
            {{ __('faq.need_help') }}
        </h3>

        <p class="text-gray-500 mt-2">
            {{ __('faq.help_desc') }}
        </p>

        <a href="{{ route('dashboard') }}"
           class="inline-block mt-5 px-6 py-3 rounded-2xl bg-indigo-600 text-white hover:bg-indigo-700 transition">

            {{ __('faq.dashboard') }}
        </a>
    </div>

</div>
@endsection