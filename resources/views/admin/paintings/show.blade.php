
@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-serif text-[#292522]">
                Painting Details
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                View complete painting information.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.paintings.edit', $painting) }}"
               class="px-4 py-2 rounded-lg bg-[#45513D] text-white">
                Edit Painting
            </a>

            <a href="{{ route('admin.paintings.index') }}"
               class="px-4 py-2 rounded-lg border border-[#B18A50] text-[#292522]">
                Back
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 grid md:grid-cols-2 gap-8">

        {{-- Painting Images --}}
        <div>
            @php
                $primaryImage = $painting->primaryImage
                    ?? $painting->images->first();
            @endphp

            @if($primaryImage)
                <img src="{{ asset('storage/' . $primaryImage->image_path) }}"
                     class="w-full h-96 object-cover rounded-xl"
                     alt="{{ $painting->title }}">
            @else
                <div class="h-96 bg-[#F8F4EC] rounded-xl flex items-center justify-center">
                    No image available
                </div>
            @endif

            @if($painting->images->count() > 1)
                <div class="grid grid-cols-4 gap-3 mt-4">
                    @foreach($painting->images as $image)
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             class="w-full h-24 object-cover rounded-lg"
                             alt="{{ $image->alt_text ?? $painting->title }}">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Painting Information --}}
        <div>
            <h2 class="text-2xl font-serif text-[#292522] mb-3">
                {{ $painting->title }}
            </h2>

            <p class="text-gray-500 mb-5">
                {{ $painting->category->name ?? 'Uncategorized' }}
            </p>

            <div class="space-y-4 text-sm">

                <div>
                    <span class="text-gray-500">Price</span>
                    <p class="font-semibold text-lg">
                        Rs. {{ number_format($painting->price, 2) }}
                    </p>
                </div>

                @if($painting->discount_price)
                    <div>
                        <span class="text-gray-500">Discount Price</span>
                        <p class="font-semibold text-lg">
                            Rs. {{ number_format($painting->discount_price, 2) }}
                        </p>
                    </div>
                @endif

                <div>
                    <span class="text-gray-500">Stock</span>
                    <p>{{ $painting->stock }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Availability</span>
                    <p>{{ $painting->is_available ? 'Available' : 'Not Available' }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Publication Status</span>
                    <p class="capitalize">{{ $painting->status }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Dimensions</span>
                    <p>{{ $painting->dimensions ?? 'Not specified' }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Weight</span>
                    <p>
                        {{ $painting->weight ?? 'Not specified' }}
                        {{ $painting->weight ? ($painting->weight_unit ?? 'kg') : '' }}
                    </p>
                </div>

                <div>
                    <span class="text-gray-500">Material</span>
                    <p>{{ $painting->material ?? 'Not specified' }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Technique</span>
                    <p>{{ $painting->technique ?? 'Not specified' }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Framing</span>
                    <p>{{ $painting->framing ?? 'Not specified' }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Featured</span>
                    <p>{{ $painting->is_featured ? 'Yes' : 'No' }}</p>
                </div>

                <div>
                    <span class="text-gray-500">Views</span>
                    <p>{{ $painting->views_count }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="bg-white rounded-2xl shadow-sm p-6 mt-6">
        <h3 class="text-xl font-serif mb-3">Description</h3>

        <p class="text-gray-600 whitespace-pre-line">
            {{ $painting->description ?? 'No description added.' }}
        </p>
    </div>

</div>
@endsection
