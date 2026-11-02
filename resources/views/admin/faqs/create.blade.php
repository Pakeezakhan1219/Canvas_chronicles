
@extends('layouts.admin')

@section('title', 'Add FAQ')
@section('page-heading', 'Add New FAQ')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-xl border border-[#EEE5D7] shadow-sm p-5 sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-[#292522]">FAQ Information</h2>
            <p class="text-sm text-gray-500 mt-1">
                Add a question and its answer for your website visitors.
            </p>
        </div>

        <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="question" class="block text-sm font-medium text-[#292522] mb-2">
                    Question <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="question"
                    name="question"
                    value="{{ old('question') }}"
                    maxlength="500"
                    required
                    placeholder="e.g. Do you offer international shipping?"
                    class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D] focus:border-transparent"
                >

                @error('question')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="answer" class="block text-sm font-medium text-[#292522] mb-2">
                    Answer <span class="text-red-500">*</span>
                </label>

                <textarea
                    id="answer"
                    name="answer"
                    rows="6"
                    maxlength="5000"
                    required
                    placeholder="Write the answer here..."
                    class="w-full rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D] focus:border-transparent resize-y"
                >{{ old('answer') }}</textarea>

                @error('answer')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-medium text-[#292522] mb-2">
                    Display Order
                </label>

                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    value="{{ old('sort_order', 0) }}"
                    min="0"
                    class="w-full sm:w-48 rounded-lg border border-[#DDD3C4] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#45513D]"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Lower numbers appear first.
                </p>

                @error('sort_order')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-start gap-3">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', true) ? 'checked' : '' }}
                    class="mt-1 h-4 w-4 rounded border-gray-300 text-[#45513D] focus:ring-[#45513D]"
                >

                <div>
                    <label for="is_active" class="text-sm font-medium text-[#292522]">
                        Active FAQ
                    </label>
                    <p class="text-xs text-gray-500 mt-1">
                        Active FAQs can be displayed on the customer-facing website.
                    </p>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-5 border-t border-[#EEE5D7]">
                <a href="{{ route('admin.faqs.index') }}"
                   class="px-5 py-3 rounded-lg border border-[#DDD3C4] text-center text-sm font-medium text-gray-600 hover:bg-[#F8F4EC]">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-3 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2E] transition">
                    Save FAQ
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
