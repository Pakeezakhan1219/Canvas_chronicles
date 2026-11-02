
@extends('layouts.admin')

@section('title', 'Store Settings')
@section('page-heading', 'Store Settings')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h2 class="text-xl font-semibold text-[#292522]">Manage Your Store</h2>
        <p class="text-sm text-gray-500 mt-1">
            Update your store information, contact details, shipping charges, and artist profile.
        </p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Store Information --}}
        <div class="bg-white rounded-xl border border-[#EEE5D7] shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-[#EEE5D7]">
                <h3 class="text-lg font-semibold text-[#292522]">Store Information</h3>
                <p class="text-sm text-gray-500 mt-1">Basic details about your art store.</p>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="store_name" class="block text-sm font-medium text-[#292522] mb-2">
                        Store Name
                    </label>
                    <input
                        type="text"
                        id="store_name"
                        name="store_name"
                        value="{{ old('store_name', $settings['store_name'] ?? '') }}"
                        maxlength="150"
                        placeholder="Canvas Chronicles"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    @error('store_name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="store_email" class="block text-sm font-medium text-[#292522] mb-2">
                        Store Email
                    </label>
                    <input
                        type="email"
                        id="store_email"
                        name="store_email"
                        value="{{ old('store_email', $settings['store_email'] ?? '') }}"
                        placeholder="hello@example.com"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    @error('store_email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="store_phone" class="block text-sm font-medium text-[#292522] mb-2">
                        Store Phone
                    </label>
                    <input
                        type="text"
                        id="store_phone"
                        name="store_phone"
                        value="{{ old('store_phone', $settings['store_phone'] ?? '') }}"
                        maxlength="30"
                        placeholder="+92 300 1234567"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    @error('store_phone')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="store_address" class="block text-sm font-medium text-[#292522] mb-2">
                        Store Address
                    </label>
                    <textarea
                        id="store_address"
                        name="store_address"
                        rows="2"
                        maxlength="500"
                        placeholder="Enter your store address"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                    @error('store_address')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Social Media --}}
        <div class="bg-white rounded-xl border border-[#EEE5D7] shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-[#EEE5D7]">
                <h3 class="text-lg font-semibold text-[#292522]">Social Media & Contact</h3>
                <p class="text-sm text-gray-500 mt-1">Add your social media and WhatsApp details.</p>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="instagram_url" class="block text-sm font-medium text-[#292522] mb-2">
                        Instagram URL
                    </label>
                    <input
                        type="url"
                        id="instagram_url"
                        name="instagram_url"
                        value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}"
                        placeholder="https://www.instagram.com/yourpage"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    @error('instagram_url')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp_number" class="block text-sm font-medium text-[#292522] mb-2">
                        WhatsApp Number
                    </label>
                    <input
                        type="text"
                        id="whatsapp_number"
                        name="whatsapp_number"
                        value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"
                        maxlength="30"
                        placeholder="923001234567"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    <p class="text-xs text-gray-500 mt-1">Include country code, without the + sign.</p>
                    @error('whatsapp_number')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Shipping and Currency --}}
        <div class="bg-white rounded-xl border border-[#EEE5D7] shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-[#EEE5D7]">
                <h3 class="text-lg font-semibold text-[#292522]">Shipping & Currency</h3>
                <p class="text-sm text-gray-500 mt-1">Configure delivery charges and store currency.</p>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="shipping_cost" class="block text-sm font-medium text-[#292522] mb-2">
                        Shipping Cost
                    </label>
                    <input
                        type="number"
                        id="shipping_cost"
                        name="shipping_cost"
                        value="{{ old('shipping_cost', $settings['shipping_cost'] ?? '') }}"
                        min="0"
                        step="0.01"
                        placeholder="350"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    @error('shipping_cost')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="free_shipping_threshold" class="block text-sm font-medium text-[#292522] mb-2">
                        Free Shipping Threshold
                    </label>
                    <input
                        type="number"
                        id="free_shipping_threshold"
                        name="free_shipping_threshold"
                        value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? '') }}"
                        min="0"
                        step="0.01"
                        placeholder="5000"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                    <p class="text-xs text-gray-500 mt-1">
                        Orders at or above this amount qualify for free shipping, if your checkout uses this setting.
                    </p>
                    @error('free_shipping_threshold')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="currency" class="block text-sm font-medium text-[#292522] mb-2">
                        Currency
                    </label>
                    <select
                        id="currency"
                        name="currency"
                        class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                    >
                        @foreach(['PKR', 'USD', 'GBP', 'EUR'] as $currency)
                            <option value="{{ $currency }}"
                                {{ old('currency', $settings['currency'] ?? 'PKR') === $currency ? 'selected' : '' }}>
                                {{ $currency }}
                            </option>
                        @endforeach
                    </select>
                    @error('currency')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Artist Profile --}}
        <div class="bg-white rounded-xl border border-[#EEE5D7] shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-[#EEE5D7]">
                <h3 class="text-lg font-semibold text-[#292522]">Artist Profile</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Share information about the artist behind Canvas Chronicles.
                </p>
            </div>

            <div class="p-5 sm:p-7">
                <label for="about_artist" class="block text-sm font-medium text-[#292522] mb-2">
                    About the Artist
                </label>

                <textarea
                    id="about_artist"
                    name="about_artist"
                    rows="7"
                    maxlength="5000"
                    placeholder="Write a short introduction about the artist, their journey, inspiration, and artistic style..."
                    class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D] resize-y"
                >{{ old('about_artist', $settings['about_artist'] ?? '') }}</textarea>

                @error('about_artist')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Save --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="w-full sm:w-auto px-8 py-3 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2E] transition shadow-sm"
            >
                Save Settings
            </button>
        </div>

    </form>
</div>
@endsection
