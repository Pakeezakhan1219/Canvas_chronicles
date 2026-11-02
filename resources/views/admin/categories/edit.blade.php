
@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-heading', 'Edit Category')

@section('content')
<div class="max-w-3xl">

    <div class="bg-white rounded-xl border border-[#EEE5D7] p-6 sm:p-8">

        <div class="mb-7">
            <h2 class="text-xl font-semibold text-[#292522]">
                Update Category
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Edit the information for {{ $category->name }}.
            </p>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-[#292522] mb-2">
                    Category Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    maxlength="150"
                    class="w-full rounded-lg border border-[#D8CEBE] px-4 py-3 focus:ring-2 focus:ring-[#45513D] focus:border-[#45513D] outline-none"
                >

                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-[#292522] mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    maxlength="1000"
                    class="w-full rounded-lg border border-[#D8CEBE] px-4 py-3 focus:ring-2 focus:ring-[#45513D] focus:border-[#45513D] outline-none"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#292522] mb-3">
                    Current Category Image
                </label>

                @if($category->image)
                    <img
                        src="{{ asset('storage/' . $category->image) }}"
                        alt="{{ $category->name }}"
                        class="w-40 h-40 object-cover rounded-lg border border-[#EEE5D7] mb-4"
                    >
                @else
                    <div class="w-40 h-40 rounded-lg bg-[#F8F4EC] flex items-center justify-center text-4xl mb-4">
                        🎨
                    </div>
                    <p class="text-xs text-gray-500 mb-4">
                        No image has been uploaded for this category.
                    </p>
                @endif

                <label for="image" class="block text-sm font-medium text-[#292522] mb-2">
                    Replace Category Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/*"
                    class="w-full rounded-lg border border-[#D8CEBE] p-3 text-sm"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Leave empty to keep the current image. Maximum size: 2 MB.
                </p>

                @error('image')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <div id="imagePreviewContainer" class="hidden mt-4">
                    <p class="text-sm font-medium text-gray-600 mb-2">
                        New Image Preview
                    </p>
                    <img id="imagePreview"
                         src=""
                         alt="New category preview"
                         class="w-40 h-40 object-cover rounded-lg border border-[#EEE5D7]">
                </div>
            </div>

            <div class="bg-[#F8F4EC] rounded-lg p-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                        class="w-5 h-5 rounded border-gray-300 text-[#45513D] focus:ring-[#45513D]"
                    >

                    <span>
                        <span class="block text-sm font-semibold text-[#292522]">
                            Active Category
                        </span>
                        <span class="block text-xs text-gray-500 mt-1">
                            Allow this category to be displayed to customers.
                        </span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-[#EEE5D7]">
                <button type="submit"
                        class="px-6 py-3 bg-[#45513D] text-white rounded-lg hover:bg-[#35402F] transition">
                    Update Category
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="px-6 py-3 text-center border border-[#D8CEBE] text-[#45513D] rounded-lg hover:bg-[#F8F4EC] transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');

        if (file) {
            preview.src = URL.createObjectURL(file);
            container.classList.remove('hidden');
        } else {
            preview.src = '';
            container.classList.add('hidden');
        }
    });
</script>
@endpush
