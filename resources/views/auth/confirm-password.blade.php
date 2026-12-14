<x-guest-layout>

    {{-- HEADER --}}
    <div class="text-center mb-6">

        <h2 class="text-xl sm:text-2xl font-bold text-gray-800">
            Confirm Password 🔒
        </h2>

        <p class="mt-2 text-sm text-gray-500 leading-relaxed px-2">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>

    </div>



    {{-- GLOBAL ERROR --}}
    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4">
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    {{-- SUCCESS MESSAGE --}}
    @if (session('status'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif



    {{-- FORM --}}
    <form method="POST"
          action="{{ route('password.confirm') }}"
          class="space-y-5"
          id="confirmPasswordForm">

        @csrf

        {{-- PASSWORD --}}
        <div>

            <x-input-label for="password"
                           :value="__('Password')"
                           class="text-sm font-semibold text-gray-700" />

            <div class="relative mt-2">

                <x-text-input
                    id="password"
                    class="block w-full rounded-xl border-gray-200 shadow-sm
                           focus:border-indigo-500 focus:ring-indigo-500 pr-12"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    maxlength="100"
                    autocomplete="current-password"
                    placeholder="Enter your password" />

                {{-- TOGGLE PASSWORD --}}
                <button type="button"
                        onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 px-4 text-gray-400 hover:text-gray-600">

                    👁️

                </button>

            </div>

            {{-- INLINE ERROR --}}
            <p id="passwordError"
               class="mt-2 text-sm text-red-500 hidden">
                Password must be at least 8 characters.
            </p>

            <x-input-error :messages="$errors->get('password')"
                           class="mt-2 text-sm" />

        </div>



        {{-- BUTTON --}}
        <div class="pt-2">

            <x-primary-button
                id="submitBtn"
                class="w-full justify-center py-3 rounded-xl text-sm sm:text-base">

                {{ __('Confirm') }}

            </x-primary-button>

        </div>

    </form>



    {{-- SCRIPT --}}
    <script>

        const passwordInput = document.getElementById('password');
        const passwordError = document.getElementById('passwordError');
        const form = document.getElementById('confirmPasswordForm');
        const submitBtn = document.getElementById('submitBtn');

        // SHOW / HIDE PASSWORD
        function togglePassword() {

            passwordInput.type =
                passwordInput.type === 'password'
                    ? 'text'
                    : 'password';
        }

        // LIVE VALIDATION
        passwordInput.addEventListener('input', function () {

            if (this.value.length < 8) {

                passwordError.classList.remove('hidden');

            } else {

                passwordError.classList.add('hidden');

            }

        });

        // PREVENT EMPTY / INVALID SUBMIT
        form.addEventListener('submit', function (e) {

            if (passwordInput.value.trim() === '') {

                e.preventDefault();

                passwordError.textContent = 'Password is required.';
                passwordError.classList.remove('hidden');

                return;
            }

            if (passwordInput.value.length < 8) {

                e.preventDefault();

                passwordError.textContent = 'Password must be at least 8 characters.';
                passwordError.classList.remove('hidden');

                return;
            }

            // LOADING BUTTON
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Processing...';

        });

    </script>

</x-guest-layout>