
<x-guest-layout>

    {{-- LOGIN CARD --}}
    <div class="bg-white border border-[#E9DFC9] shadow-[0_12px_45px_rgba(69,81,61,0.07)] rounded-2xl px-6 py-9 sm:px-10 sm:py-11">

        {{-- HEADING --}}
        <div class="text-center mb-9">

            <p class="text-[10px] uppercase tracking-[0.3em] text-[#B18A50] mb-3">
                Welcome to our world
            </p>

            <h1 class="brand-font text-5xl text-[#292522]">
                Welcome Back
            </h1>

            <p class="text-sm text-[#81786D] mt-3 leading-6">
                Sign in to explore your collection and manage your orders.
            </p>

            <div class="flex justify-center items-center gap-3 mt-5 text-[#B18A50]">
                <span class="w-10 h-px bg-[#D6BC91]"></span>
                <span>✦</span>
                <span class="w-10 h-px bg-[#D6BC91]"></span>
            </div>

        </div>


        {{-- SESSION STATUS --}}
        <x-auth-session-status
            class="mb-5 text-sm text-[#45513D]"
            :status="session('status')"
        />


        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- EMAIL --}}
            <div>
                <x-input-label
                    for="email"
                    :value="__('Email Address')"
                    class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
                />

                <x-text-input
                    id="email"
                    class="block mt-2 w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] placeholder:text-[#AAA093] focus:border-[#B18A50] focus:ring-[#B18A50]"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter your email address"
                />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />
            </div>


            {{-- PASSWORD --}}
            <div class="mt-6">

                <div class="flex items-center justify-between">

                    <x-input-label
                        for="password"
                        :value="__('Password')"
                        class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
                    />

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-xs text-[#80613B] hover:text-[#45513D] transition underline underline-offset-4">
                            Forgot password?
                        </a>
                    @endif

                </div>

                <x-text-input
                    id="password"
                    class="block mt-2 w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] placeholder:text-[#AAA093] focus:border-[#B18A50] focus:ring-[#B18A50]"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                />

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />

            </div>


            {{-- REMEMBER ME --}}
            <div class="mt-5">

                <label for="remember_me" class="inline-flex items-center cursor-pointer">

                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-[#D6C8B3] text-[#45513D] shadow-sm focus:ring-[#B18A50]"
                    >

                    <span class="ms-2 text-xs text-[#81786D]">
                        {{ __('Remember me') }}
                    </span>

                </label>

            </div>


            {{-- LOGIN BUTTON --}}
            <div class="mt-7">

                <x-primary-button
                    class="w-full justify-center py-4 rounded-lg bg-[#45513D] hover:bg-[#343E2F] active:bg-[#292F25] focus:ring-[#B18A50] text-white text-[11px] uppercase tracking-[0.22em] font-semibold transition duration-300"
                >
                    {{ __('Sign In') }}
                </x-primary-button>

            </div>

        </form>


        {{-- REGISTER --}}
        @if (Route::has('register'))

            <div class="mt-8 pt-6 border-t border-[#EEE5D7] text-center">

                <p class="text-sm text-[#81786D]">
                    New to Canvas Chronicles?
                </p>

                <a href="{{ route('register') }}"
                   class="inline-block mt-2 text-sm font-semibold text-[#45513D] hover:text-[#B18A50] transition underline underline-offset-4">
                    Create Your Account
                </a>

            </div>

        @endif

    </div>

</x-guest-layout>
```