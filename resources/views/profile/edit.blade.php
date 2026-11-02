
<x-app-layout>
    <x-slot name="header">
        <div>
        
            <h2 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl font-medium text-[#292522]">
                My Profile
            </h2>
            <p class="text-sm text-[#81786D] mt-2">
                Manage your account information and security settings.
            </p>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F8F4EC] min-h-screen">
        <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 space-y-7">

            <!-- Profile Information -->
            <section class="bg-white border border-[#E9DFC9] rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 sm:px-8 py-5 border-b border-[#EEE5D7]">
                    <p class="text-[10px] uppercase tracking-[0.25em] text-[#B18A50]">
                        Personal Details
                    </p>
                    <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#292522] mt-1">
                        Profile Information
                    </h3>
                    <p class="text-sm text-[#81786D] mt-1">
                        Update your name and email address.
                    </p>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </section>

            <!-- Update Password -->
            <section class="bg-white border border-[#E9DFC9] rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 sm:px-8 py-5 border-b border-[#EEE5D7]">
                    <p class="text-[10px] uppercase tracking-[0.25em] text-[#B18A50]">
                        Account Security
                    </p>
                    <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#292522] mt-1">
                        Update Password
                    </h3>
                    <p class="text-sm text-[#81786D] mt-1">
                        Choose a strong password to keep your account secure.
                    </p>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </section>

            <!-- Delete Account -->
            <section class="bg-white border border-[#E9DFC9] rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 sm:px-8 py-5 border-b border-[#EEE5D7]">
                    <p class="text-[10px] uppercase tracking-[0.25em] text-[#B18A50]">
                        Account Management
                    </p>
                    <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#292522] mt-1">
                        Delete Account
                    </h3>
                    <p class="text-sm text-[#81786D] mt-1">
                        Permanently remove your account and associated data.
                    </p>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
