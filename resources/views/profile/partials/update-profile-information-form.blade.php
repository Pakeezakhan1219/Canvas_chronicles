
<section>
   
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <!-- Name -->
        <div>
            <x-input-label
                for="name"
                :value="__('Full Name')"
                class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
            />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-2 block w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label
                for="email"
                :value="__('Email Address')"
                class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-2 block w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 rounded-lg border border-[#E9DFC9] bg-[#FAF8F4] p-4">
                    <p class="text-sm text-[#81786D] leading-6">
                        {{ __('Your email address is unverified.') }}
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 text-sm font-medium text-[#80613B] hover:text-[#45513D] underline underline-offset-4 transition"
                    >
                        {{ __('Click here to resend the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-3 text-sm font-medium text-[#45513D]">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Save Button -->
        <div class="flex flex-wrap items-center gap-4 pt-2">
            <x-primary-button class="px-8 py-3 rounded-lg bg-[#45513D] hover:bg-[#343E2F] active:bg-[#292F25] focus:ring-[#B18A50] text-white text-[11px] uppercase tracking-[0.18em] font-semibold transition duration-300">
                {{ __('Save Changes') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#45513D] font-medium"
                >
                    <span class="mr-1">✓</span> {{ __('Changes saved successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
