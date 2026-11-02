
<x-guest-layout>
    <div class="bg-white border border-[#E9DFC9] shadow-[0_12px_45px_rgba(69,81,61,0.07)] rounded-2xl px-6 py-9 sm:px-10 sm:py-10">

        <!-- Heading -->
        <div class="text-center mb-8">
            <p class="text-[10px] uppercase tracking-[0.3em] text-[#B18A50] mb-3">
                One Last Step
            </p>

            <h1 class="brand-font text-5xl text-[#292522]">
                Verify Your Email
            </h1>

            <div class="flex justify-center items-center gap-3 mt-5 text-[#B18A50]">
                <span class="w-10 h-px bg-[#D6BC91]"></span>
                <span>✦</span>
                <span class="w-10 h-px bg-[#D6BC91]"></span>
            </div>
        </div>

        <!-- Message -->
        <div class="text-center mb-7">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#F8F4EC] flex items-center justify-center mb-5">
                <svg class="w-7 h-7 text-[#80613B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

            <p class="text-sm text-[#81786D] leading-7">
                {{ __('Thanks for signing up! Before getting started, please verify your email address by clicking the link we just sent you. If you did not receive the email, we will gladly send you another.') }}
            </p>
        </div>

        <!-- Verification Success Message -->
        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 rounded-lg border border-[#DCE6D8] bg-[#F3F7F0] px-4 py-4 text-sm text-[#45513D] text-center leading-6">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <!-- Resend Verification -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="w-full justify-center py-4 rounded-lg bg-[#45513D] hover:bg-[#343E2F] active:bg-[#292F25] focus:ring-[#B18A50] text-white text-[11px] uppercase tracking-[0.16em] font-semibold transition duration-300">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <!-- Logout -->
        <div class="mt-7 pt-6 border-t border-[#EEE5D7] text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="text-sm text-[#81786D] hover:text-[#B18A50] transition underline underline-offset-4"
                >
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>

    </div>
</x-guest-layout>
