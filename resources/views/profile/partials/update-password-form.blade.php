
<section>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div>
            <x-input-label
                for="update_password_current_password"
                :value="__('Current Password')"
                class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-2 block w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                autocomplete="current-password"
                placeholder="Enter your current password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        <!-- New Password -->
        <div>
            <x-input-label
                for="update_password_password"
                :value="__('New Password')"
                class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-2 block w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                autocomplete="new-password"
                placeholder="Enter your new password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label
                for="update_password_password_confirmation"
                :value="__('Confirm New Password')"
                class="text-[11px] uppercase tracking-[0.15em] text-[#45513D] font-semibold"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-2 block w-full rounded-lg border-[#E9DFC9] bg-[#FAF8F4] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-[#B18A50]"
                autocomplete="new-password"
                placeholder="Confirm your new password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <!-- Save Button -->
        <div class="flex flex-wrap items-center gap-4 pt-2">
            <x-primary-button class="px-8 py-3 rounded-lg bg-[#45513D] hover:bg-[#343E2F] active:bg-[#292F25] focus:ring-[#B18A50] text-white text-[11px] uppercase tracking-[0.18em] font-semibold transition duration-300">
                {{ __('Update Password') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#45513D] font-medium"
                >
                    <span class="mr-1">✓</span> {{ __('Password updated successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
