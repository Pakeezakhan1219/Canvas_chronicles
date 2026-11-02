@extends('layouts.admin')

@section('title', 'Add Painting')
@section('page-heading', 'Add New Painting')

@section('content')
    <div class="max-w-4xl mx-auto space-y-8">

        <div>
            <a href="{{ route('admin.paintings.index') }}" class="text-sm text-[#80613B] hover:underline">
                ← Back to Paintings
            </a>

            <h1 class="text-3xl font-serif text-[#292522] mt-4">Add New Painting</h1>
            <p class="text-sm text-gray-500 mt-1">Add a new artwork to your collection.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.paintings.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white p-5 sm:p-8 rounded-xl shadow-sm border border-[#EEE5D7] space-y-6">

            @csrf

            <div>
                <label class="block text-sm font-medium text-[#292522] mb-2">Painting Title</label>
                <input type="text" name="title" value="{{ old('title') }}"
                    class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#45513D] outline-none"
                    placeholder="Enter painting title" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#292522] mb-2">Description</label>
                <textarea name="description" rows="5"
                    class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#45513D] outline-none"
                    placeholder="Describe your artwork">{{ old('description') }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-6">

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-[#292522] mb-2">Category</label>
                        <select name="category_id" class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3" required>
                            <option value="">Select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#292522] mb-2">Price (Rs.)</label>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01"
                            class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#292522] mb-2">Discount Price (Rs.)</label>
                        <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0"
                            step="0.01" class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3"
                            placeholder="Optional">
                        <p class="text-xs text-gray-500 mt-1">Must be lower than the original price.</p>
                    </div>
                </div>

            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-[#292522] mb-2">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', 1) }}" min="0"
                        class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#292522] mb-2">Status</label>
                    <select name="status" class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3" required>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <!-- Artwork Details -->
                <div class="border-t border-[#EEE5D7] pt-6 space-y-5">

                    <h2 class="text-xl font-serif text-[#292522]">Artwork Details</h2>

                    <div class="grid sm:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">Dimensions</label>
                            <input type="text" name="dimensions" value="{{ old('dimensions') }}"
                                placeholder="e.g. 24 x 36 inches"
                                class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">Weight</label>
                            <input type="number" name="weight" value="{{ old('weight') }}" min="0" step="0.01"
                                placeholder="e.g. 2.5" class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">Weight Unit</label>
                            <select name="weight_unit" class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                                <option value="kg" {{ old('weight_unit', 'kg') == 'kg' ? 'selected' : '' }}>Kilograms
                                    (kg)</option>
                                <option value="g" {{ old('weight_unit') == 'g' ? 'selected' : '' }}>Grams (g)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">Material</label>
                            <input type="text" name="material" value="{{ old('material') }}"
                                placeholder="e.g. Canvas, Acrylic"
                                class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">Technique</label>
                            <input type="text" name="technique" value="{{ old('technique') }}"
                                placeholder="e.g. Oil painting, Watercolor"
                                class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">Framing</label>
                            <select name="framing" class="w-full border border-[#DDD3C3] rounded-lg px-4 py-3">
                                <option value="">Select framing</option>
                                <option value="Framed" {{ old('framing') == 'Framed' ? 'selected' : '' }}>Framed</option>
                                <option value="Unframed" {{ old('framing') == 'Unframed' ? 'selected' : '' }}>Unframed
                                </option>
                            </select>
                        </div>

                        {{-- Availability --}}
                        <div>
                            <label class="block text-sm font-medium text-[#292522] mb-2">
                                Availability
                            </label>

                            <select name="is_available" required
                                class="w-full border border-[#EEE5D7] rounded-lg px-4 py-3 focus:ring-[#45513D] focus:border-[#45513D]">
                                <option value="1" {{ old('is_available', '1') == '1' ? 'selected' : '' }}>
                                    Available
                                </option>

                                <option value="0" {{ old('is_available') === '0' ? 'selected' : '' }}>
                                    Not Available
                                </option>
                            </select>

                            @error('is_available')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            <!-- Multiple Painting Images -->
            <div>
                <label class="block text-sm font-medium text-[#292522] mb-2">
                    Painting Images
                </label>

                <div class="border-2 border-dashed border-[#DDD3C3] rounded-xl p-5 sm:p-6 text-center bg-[#F8F4EC]/50">
                    <input type="file" id="paintingImages" name="images[]" accept="image/*" multiple class="hidden">

                    <label for="paintingImages" class="cursor-pointer block">
                        <div class="text-3xl mb-2">📷</div>
                        <p class="text-sm font-medium text-[#45513D]">
                            Click to select painting images
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            You can select up to 10 images. Maximum 5 MB per image.
                        </p>
                    </label>
                </div>

                <p class="text-xs text-gray-500 mt-3">
                    Select one image as the primary image. It will be used as the main display image.
                </p>

                <div id="imagePreview" class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-5">
                </div>

                <p id="imageCount" class="text-xs text-gray-500 mt-3"></p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="submit" class="bg-[#45513D] text-white px-7 py-3 rounded-lg hover:bg-[#80613B] transition">
                    Save Painting
                </button>

                <a href="{{ route('admin.paintings.index') }}"
                    class="text-center border border-[#DDD3C3] px-7 py-3 rounded-lg hover:bg-[#F8F4EC] transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('paintingImages');
            const preview = document.getElementById('imagePreview');
            const count = document.getElementById('imageCount');
            const form = input.closest('form');

            let selectedFiles = [];
            let primaryIndex = 0;

            function renderImages() {
                preview.innerHTML = '';

                selectedFiles.forEach((file, index) => {
                    const reader = new FileReader();

                    reader.onload = function(event) {
                        const card = document.createElement('div');
                        card.className = 'relative border rounded-xl p-2 bg-white';

                        const image = document.createElement('img');
                        image.src = event.target.result;
                        image.className = 'w-full h-36 object-cover rounded-lg';

                        const label = document.createElement('label');
                        label.className = 'flex items-center gap-2 text-xs mt-3 cursor-pointer';

                        const radio = document.createElement('input');
                        radio.type = 'radio';
                        radio.name = 'primary_image';
                        radio.value = index;
                        radio.checked = index === primaryIndex;
                        radio.className = 'accent-[#45513D]';

                        radio.addEventListener('change', function() {
                            primaryIndex = index;
                            renderImages();
                        });

                        const labelText = document.createElement('span');
                        labelText.textContent = index === primaryIndex ?
                            'Primary image' :
                            'Set as primary';

                        label.appendChild(radio);
                        label.appendChild(labelText);

                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.textContent = 'Remove';
                        remove.className = 'text-red-600 text-xs mt-2 hover:underline';

                        remove.addEventListener('click', function() {
                            selectedFiles.splice(index, 1);

                            if (selectedFiles.length === 0) {
                                primaryIndex = 0;
                            } else if (index === primaryIndex) {
                                primaryIndex = 0;
                            } else if (index < primaryIndex) {
                                primaryIndex--;
                            }

                            updateInput();
                        });

                        card.appendChild(image);
                        card.appendChild(label);
                        card.appendChild(remove);

                        preview.appendChild(card);
                    };

                    reader.readAsDataURL(file);
                });

                count.textContent = selectedFiles.length + ' image(s) selected';
            }

            function updateInput() {
                const dataTransfer = new DataTransfer();

                selectedFiles.forEach(file => dataTransfer.items.add(file));

                input.files = dataTransfer.files;
                renderImages();
            }

            input.addEventListener('change', function() {
                const newFiles = Array.from(input.files);

                if (selectedFiles.length + newFiles.length > 10) {
                    alert('You can upload a maximum of 10 images.');
                    return;
                }

                selectedFiles = [...selectedFiles, ...newFiles];
                updateInput();
            });

            form.addEventListener('submit', function(event) {
                if (selectedFiles.length === 0) {
                    event.preventDefault();
                    alert('Please select at least one painting image.');
                    return;
                }

                if (selectedFiles.some(file => file.size > 5 * 1024 * 1024)) {
                    event.preventDefault();
                    alert('Each image must be 5 MB or smaller.');
                    return;
                }
            });
        });
    </script>
@endsection
