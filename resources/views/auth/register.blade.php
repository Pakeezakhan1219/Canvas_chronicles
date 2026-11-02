
<x-guest-layout>
    <div class="bg-white border border-[#E9DFC9] shadow-[0_12px_45px_rgba(69,81,61,0.07)] rounded-2xl px-6 py-8 sm:px-10 sm:py-9">

        <!-- Heading -->
        <div class="text-center mb-8">
            <p class="text-[10px] uppercase tracking-[0.3em] text-[#B18A50] mb-3">
                Become Part of Our World
            </p>

            <h1 class="brand-font text-5xl text-[#292522]">
                Create Account
            </h1>

            <p class="text-sm text-[#81786D] mt-3 leading-6">
                Join us and discover art that tells a story.
            </p>

            <div class="flex justify-center items-center gap-3 mt-5 text-[#B18A50]">
                <span class="w-10 h-px bg-[#D6BC91]"></span>
                <span>✦</span>
                <span class="w-10 h-px bg-[#D6BC91]"></span>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label
                    for="name"
                    :value="__('Full Name')"
                    class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
                />

                <x-text-input
                    id="name"
                    class="block mt-2 w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Enter your full name"
                />

                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div class="mt-5">
                <x-input-label
                    for="email"
                    :value="__('Email Address')"
                    class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
                />

                <x-text-input
                    id="email"
                    class="block mt-2 w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="Enter your email address"
                />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-5">
                <x-input-label
                    for="password"
                    :value="__('Password')"
                    class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
                />

                <x-text-input
                    id="password"
                    class="block mt-2 w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Create a password"
                />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-5">
                <x-input-label
                    for="password_confirmation"
                    :value="__('Confirm Password')"
                    class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
                />

                <x-text-input
                    id="password_confirmation"
                    class="block mt-2 w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm your password"
                />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Register Button -->
            <div class="mt-7">
                <x-primary-button class="w-full justify-center py-4 rounded-lg bg-[#45513D] hover:bg-[#343E2F] active:bg-[#292F25] focus:ring-[#B18A50] text-white text-[11px] uppercase tracking-[0.22em] font-semibold transition duration-300">
                    {{ __('Create Account') }}
                </x-primary-button>
            </div>
        </form>

        <!-- Login Link -->
        <div class="mt-7 pt-6 border-t border-[#EEE5D7] text-center">
            <p class="text-sm text-[#81786D]">
                Already have an account?
            </p>

            <a
                href="{{ route('login') }}"
                class="inline-block mt-2 text-sm font-semibold text-[#45513D] hover:text-[#B18A50] transition underline underline-offset-4"
            >
                Sign In
            </a>
        </div>

    </div>
</x-guest-layout>
