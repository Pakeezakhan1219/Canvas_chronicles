
@extends('layouts.admin')

@section('title', 'Edit Painting')
@section('page-heading', 'Edit Painting')

@section('content')
<div class="max-w-5xl mx-auto space-y-7">

    {{-- Page Heading --}}
    <div>
        <a href="{{ route('admin.paintings.index') }}"
           class="text-sm text-[#80613B] hover:underline">
            ← Back to Paintings
        </a>

        <h1 class="text-3xl font-serif text-[#292522] mt-4">
            Edit Painting
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Update artwork details and manage its images.
        </p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- MAIN UPDATE FORM --}}
    <form action="{{ route('admin.paintings.update', $painting) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-5 sm:p-8 rounded-xl shadow-sm border border-[#EEE5D7] space-y-6">

        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div>
            <label class="block text-sm font-medium mb-2">
                Painting Title
            </label>

            <input type="text"
                   name="title"
                   required
                   maxlength="200"
                   value="{{ old('title', $painting->title) }}"
                   class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">{{ old('description', $painting->description) }}</textarea>
        </div>

        {{-- Category, Price, Stock and Status --}}
        <div class="grid sm:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-medium mb-2">
                    Category
                </label>

                <select name="category_id"
                        class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">

                    <option value="">Select category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $painting->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Price (Rs.)
                </label>

                <input type="number"
                       name="price"
                       min="0"
                       step="0.01"
                       required
                       value="{{ old('price', $painting->price) }}"
                       class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Discount Price (Rs.)
                </label>

                <input type="number"
                       name="discount_price"
                       min="0"
                       step="0.01"
                       value="{{ old('discount_price', $painting->discount_price) }}"
                       class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Stock
                </label>

                <input type="number"
                       name="stock"
                       min="0"
                       required
                       value="{{ old('stock', $painting->stock) }}"
                       class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Status
                </label>

                <select name="status"
                        required
                        class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">

                    @foreach(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label)
                        <option value="{{ $value }}"
                            {{ old('status', $painting->status) == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        {{-- Artwork Details --}}
        <div class="border-t border-[#EEE5D7] pt-6 space-y-5">

            <h2 class="text-xl font-serif">
                Artwork Details
            </h2>

            <div class="grid sm:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Dimensions
                    </label>

                    <input type="text"
                           name="dimensions"
                           value="{{ old('dimensions', $painting->dimensions) }}"
                           placeholder="e.g. 24 x 36 inches"
                           class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Weight
                    </label>

                    <input type="number"
                           name="weight"
                           min="0"
                           step="0.01"
                           value="{{ old('weight', $painting->weight) }}"
                           placeholder="e.g. 2.5"
                           class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Weight Unit
                    </label>

                    <select name="weight_unit"
                            class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">

                        <option value="">Select unit</option>

                        <option value="kg"
                            {{ old('weight_unit', $painting->weight_unit) == 'kg' ? 'selected' : '' }}>
                            Kilograms (kg)
                        </option>

                        <option value="g"
                            {{ old('weight_unit', $painting->weight_unit) == 'g' ? 'selected' : '' }}>
                            Grams (g)
                        </option>

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Material
                    </label>

                    <input type="text"
                           name="material"
                           value="{{ old('material', $painting->material) }}"
                           placeholder="e.g. Canvas, Acrylic"
                           class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Technique
                    </label>

                    <input type="text"
                           name="technique"
                           value="{{ old('technique', $painting->technique) }}"
                           placeholder="e.g. Oil painting, Watercolor"
                           class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Framing
                    </label>

                    <select name="framing"
                            class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">

                        <option value="">Select framing</option>

                        <option value="Framed"
                            {{ old('framing', $painting->framing) == 'Framed' ? 'selected' : '' }}>
                            Framed
                        </option>

                        <option value="Unframed"
                            {{ old('framing', $painting->framing) == 'Unframed' ? 'selected' : '' }}>
                            Unframed
                        </option>

                    </select>
                </div>

            </div>

        </div>

        {{-- Painting Options --}}
        <div class="border-t border-[#EEE5D7] pt-6 space-y-4">

            <h2 class="text-xl font-serif">
                Painting Options
            </h2>

            <label class="flex items-center gap-3">
                <input type="checkbox"
                       name="is_available"
                       value="1"
                       {{ old('is_available', $painting->is_available) ? 'checked' : '' }}
                       class="accent-[#45513D]">

                <span class="text-sm">
                    Available for purchase
                </span>
            </label>

            <label class="flex items-center gap-3">
                <input type="checkbox"
                       name="is_featured"
                       value="1"
                       {{ old('is_featured', $painting->is_featured) ? 'checked' : '' }}
                       class="accent-[#45513D]">

                <span class="text-sm">
                    Featured artwork
                </span>
            </label>

        </div>

        {{-- Add More Images --}}
        <div class="border-t border-[#EEE5D7] pt-6">

            <h2 class="text-xl font-serif mb-4">
                Add More Images
            </h2>

            <input type="file"
                   id="newImages"
                   name="images[]"
                   accept="image/*"
                   multiple
                   class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">

            <p class="text-xs text-gray-500 mt-2">
                Select up to 10 new images per upload. Maximum 5 MB each.
                Choose a primary image below if you want one of the new images to become the main image.
            </p>

            <div id="newImagePreview"
                 class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-4">
            </div>

        </div>

        {{-- Update and Cancel Buttons --}}
        <div class="flex flex-col sm:flex-row gap-3 pt-4">

            <button type="submit"
                    class="bg-[#45513D] text-white px-7 py-3 rounded-lg hover:bg-[#80613B] transition">
                Update Painting
            </button>

            <a href="{{ route('admin.paintings.index') }}"
               class="text-center border border-[#DDD3C3] px-7 py-3 rounded-lg hover:bg-[#F8F4EC]">
                Cancel
            </a>

        </div>

    </form>
    {{-- END MAIN UPDATE FORM --}}


    {{-- CURRENT IMAGES: OUTSIDE THE UPDATE FORM --}}
    <div class="bg-white p-5 sm:p-8 rounded-xl shadow-sm border border-[#EEE5D7]">

        <h2 class="text-xl font-serif mb-4">
            Current Images
        </h2>

        @if($painting->images->count())

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

                @foreach($painting->images as $image)

                    <div class="border border-[#DDD3C3] rounded-xl p-3">

                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $image->alt_text ?? $painting->title }}"
                             class="w-full h-36 object-cover rounded-lg">

                        @if($image->is_primary)

                            <span class="inline-block mt-2 text-xs bg-[#45513D] text-white px-2 py-1 rounded">
                                Primary image
                            </span>

                        @else

                            <form action="{{ route('admin.paintings.images.primary', [$painting, $image]) }}"
                                  method="POST"
                                  class="mt-2">

                                @csrf

                                <button type="submit"
                                        class="text-xs text-[#80613B] underline">
                                    Make primary
                                </button>

                            </form>

                        @endif

                        <form action="{{ route('admin.paintings.images.destroy', [$painting, $image]) }}"
                              method="POST"
                              class="mt-2"
                              onsubmit="return confirm('Delete this image?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-xs text-red-600 underline">
                                Delete image
                            </button>

                        </form>

                    </div>

                @endforeach

            </div>

        @else

            <p class="text-sm text-gray-500">
                No images uploaded yet.
            </p>

        @endif

    </div>

</div>


{{-- NEW IMAGE PREVIEW SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('newImages');
    const preview = document.getElementById('newImagePreview');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', function () {

        preview.innerHTML = '';

        const files = Array.from(input.files);

        if (files.length > 10) {
            alert('You can select a maximum of 10 new images at a time.');
            input.value = '';
            return;
        }

        const oversizedFile = files.find(file => file.size > 5 * 1024 * 1024);

        if (oversizedFile) {
            alert('Each image must be 5 MB or smaller.');
            input.value = '';
            return;
        }

        files.forEach((file, index) => {

            const reader = new FileReader();

            reader.onload = function (event) {

                const card = document.createElement('div');
                card.className = 'border border-[#DDD3C3] rounded-xl p-2';

                const img = document.createElement('img');
                img.src = event.target.result;
                img.className = 'w-full h-32 object-cover rounded-lg';

                const label = document.createElement('label');
                label.className = 'flex items-center gap-2 text-xs mt-2';

                const radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'primary_image';
                radio.value = index;
                radio.className = 'accent-[#45513D]';

                const text = document.createElement('span');
                text.textContent = 'Make this primary';

                label.appendChild(radio);
                label.appendChild(text);

                card.appendChild(img);
                card.appendChild(label);

                preview.appendChild(card);
            };

            reader.readAsDataURL(file);

        });

    });

});
</script>
@endsection
