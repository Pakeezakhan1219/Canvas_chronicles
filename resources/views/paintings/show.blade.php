@extends('layouts.store')

@section('title', $painting->title . ' | Canvas Chronicles')

@section('content')

    {{-- BREADCRUMB --}}
    <div class="bg-[#F8F4EC] border-b border-[#E9DFC9]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-4 text-xs text-[#81786D]">
            <a href="{{ route('home') }}" class="hover:text-[#45513D]">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('paintings.index') }}" class="hover:text-[#45513D]">Paintings</a>
            <span class="mx-2">/</span>
            <span class="text-[#45513D]">{{ $painting->title }}</span>
        </div>
    </div>


    {{-- PRODUCT DETAILS --}}
    <section class="bg-[#F8F4EC] py-10 sm:py-16">

        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">

                {{-- LEFT: IMAGE GALLERY --}}
                <div x-data="{
                    activeImage: '{{ $painting->primaryImage ? asset('storage/' . $painting->primaryImage->image_path) : '' }}'
                }" class="min-w-0">

                    {{-- MAIN IMAGE --}}
                    <div
                        class="relative aspect-[4/5] sm:aspect-[4/4.5] bg-[#E9DFC9] rounded-2xl overflow-hidden border border-[#E9DFC9]">

                        @if ($painting->primaryImage)
                            <img :src="activeImage" alt="{{ $painting->title }}"
                                class="w-full h-full object-contain p-3 sm:p-5 transition duration-300">
                        @else
                            <div class="w-full h-full flex flex-col justify-center items-center text-[#81786D]">
                                <span class="text-6xl">✦</span>
                                <p class="mt-3 text-sm">Artwork image coming soon</p>
                            </div>
                        @endif

                        @if ($painting->is_featured)
                            <span
                                class="absolute top-5 left-5 bg-[#45513D] text-white text-[10px] uppercase tracking-widest px-4 py-2 rounded-full">
                                Featured Artwork
                            </span>
                        @endif

                        @if (!$painting->is_available || $painting->stock <= 0)
                            <div class="absolute inset-0 bg-black/35 flex items-center justify-center">
                                <span class="bg-white text-[#292522] px-7 py-3 text-sm uppercase tracking-widest">
                                    Not Available
                                </span>
                            </div>
                        @endif

                    </div>


                    {{-- THUMBNAILS --}}
                    @if ($painting->images->count() > 1)

                        <div class="grid grid-cols-4 sm:grid-cols-5 gap-3 mt-4">

                            @foreach ($painting->images as $image)
                                <button type="button" @click="activeImage = '{{ asset('storage/' . $image->image_path) }}'"
                                    class="aspect-square rounded-lg overflow-hidden border-2 transition"
                                    :class="activeImage === '{{ asset('storage/' . $image->image_path) }}' ?
                                        'border-[#B18A50]' : 'border-transparent hover:border-[#B18A50]'"
                                    aria-label="View artwork image">
                                    <img src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $image->alt_text ?: $painting->title }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach

                        </div>

                    @endif

                    <p class="text-xs text-[#81786D] mt-4 text-center">
                        ✦ Every artwork is unique and carefully handcrafted.
                    </p>

                </div>


                {{-- RIGHT: PRODUCT INFORMATION --}}
                <div class="flex flex-col justify-center">

                    @if ($painting->category)
                        <p class="text-xs uppercase tracking-[0.3em] text-[#B18A50] mb-4">
                            {{ $painting->category->name }}
                        </p>
                    @endif

                    <h1 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl lg:text-6xl leading-tight text-[#292522]">
                        {{ $painting->title }}
                    </h1>

                    <div class="flex items-center gap-2 mt-5 text-[#B18A50]">
                        <span>✦</span>
                        <span class="w-12 h-px bg-[#B18A50]"></span>
                        <span>✦</span>
                    </div>


                    {{-- PRICE --}}
                    <div class="flex flex-wrap items-center gap-3 mt-7">

                        @if ($painting->discount_price && $painting->discount_price < $painting->price)
                            <span class="text-2xl font-semibold text-[#45513D]">
                                Rs. {{ number_format($painting->discount_price, 0) }}
                            </span>

                            <span class="text-lg text-[#81786D] line-through">
                                Rs. {{ number_format($painting->price, 0) }}
                            </span>

                            <span class="bg-[#E9DFC9] text-[#80613B] text-xs px-3 py-1 rounded-full">
                                Special Price
                            </span>
                        @else
                            <span class="text-2xl font-semibold text-[#45513D]">
                                Rs. {{ number_format($painting->price, 0) }}
                            </span>
                        @endif

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="mt-7">
                        <h2 class="font-['Cormorant_Garamond'] text-2xl text-[#292522] mb-2">
                            About this Artwork
                        </h2>

                        <p class="text-sm leading-8 text-[#81786D] whitespace-pre-line">
                            {{ $painting->description ?: 'A beautiful handcrafted artwork created to add timeless elegance and character to your space.' }}
                        </p>
                    </div>


                    {{-- PRODUCT SPECIFICATIONS --}}
                    <div class="mt-8 border-y border-[#E9DFC9] divide-y divide-[#E9DFC9]">

                        @if ($painting->dimensions)
                            <div class="flex justify-between gap-4 py-4 text-sm">
                                <span class="text-[#81786D]">Dimensions</span>
                                <span class="text-[#292522] text-right">{{ $painting->dimensions }}</span>
                            </div>
                        @endif

                        @if ($painting->material)
                            <div class="flex justify-between gap-4 py-4 text-sm">
                                <span class="text-[#81786D]">Material</span>
                                <span class="text-[#292522] text-right">{{ $painting->material }}</span>
                            </div>
                        @endif

                        @if ($painting->technique)
                            <div class="flex justify-between gap-4 py-4 text-sm">
                                <span class="text-[#81786D]">Technique</span>
                                <span class="text-[#292522] text-right">{{ $painting->technique }}</span>
                            </div>
                        @endif

                        @if ($painting->framing)
                            <div class="flex justify-between gap-4 py-4 text-sm">
                                <span class="text-[#81786D]">Framing</span>
                                <span class="text-[#292522] text-right">{{ $painting->framing }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between gap-4 py-4 text-sm">
                            <span class="text-[#81786D]">Availability</span>

                            @if ($painting->is_available && $painting->stock > 0)
                                <span class="text-[#45513D] font-medium">In Stock</span>
                            @else
                                <span class="text-red-700 font-medium">Not Available</span>
                            @endif
                        </div>

                    </div>


                    {{-- ADD TO CART --}}
                    @if ($painting->is_available && $painting->stock > 0)
                        <form action="{{ url('/cart/add/' . $painting->id) }}" method="POST" class="mt-8"
                            x-data="{ quantity: 1 }">

                            @csrf

                            <label class="block text-xs uppercase tracking-widest text-[#81786D] mb-3">
                                Quantity
                            </label>

                            <div class="flex items-center gap-3">

                                <div class="flex items-center border border-[#D8CBB5] rounded-lg overflow-hidden bg-white">

                                    <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                                        class="w-11 h-12 text-lg text-[#45513D] hover:bg-[#E9DFC9]">
                                        −
                                    </button>

                                    <input type="number" name="quantity" x-model.number="quantity" min="1"
                                        max="{{ $painting->stock }}"
                                        class="w-12 text-center border-0 bg-transparent text-sm focus:ring-0">

                                    <button type="button"
                                        @click="quantity = Math.min({{ $painting->stock }}, quantity + 1)"
                                        class="w-11 h-12 text-lg text-[#45513D] hover:bg-[#E9DFC9]">
                                        +
                                    </button>

                                </div>

                                <button type="submit"
                                    class="flex-1 bg-[#45513D] text-white h-12 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                                    Add to Cart
                                </button>

                            </div>

                            @error('quantity')
                                <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                            @enderror

                        </form>
                    @else
                        <button disabled
                            class="mt-8 w-full bg-gray-300 text-gray-600 h-12 rounded-lg text-xs uppercase tracking-widest cursor-not-allowed">
                            Currently Unavailable
                        </button>
                    @endif


                    {{-- WISHLIST --}}
                    <form action="{{ url('/wishlist/toggle/' . $painting->id) }}" method="POST" class="mt-4">
                        @csrf

                        <button type="submit"
                            class="w-full border border-[#B18A50] text-[#80613B] h-12 rounded-lg text-xs uppercase tracking-widest hover:bg-[#E9DFC9] transition">
                            ♡ Add to Wishlist
                        </button>
                    </form>


                    {{-- LIVE VIEWERS --}}
                    {{-- LIVE VIEWERS --}}
                    <div x-data="{
                        viewers: 0,
                        interval: null,
                    
                        updateViewers() {
                            fetch('{{ route('paintings.live-viewers', $painting) }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error('Unable to fetch viewers');
                                    }
                    
                                    return response.json();
                                })
                                .then(data => {
                                    this.viewers = data.active_viewers ?? 0;
                                })
                                .catch(error => {
                                    console.error('Live viewer error:', error);
                                });
                        }
                    }" x-init="updateViewers();
                    interval = setInterval(() => updateViewers(), 30000);"
                        class="mt-6 flex items-center gap-3 text-xs text-[#81786D]">

                        <span class="relative flex h-2.5 w-2.5">
                            <span
                                class="absolute inline-flex h-full w-full rounded-full bg-green-500 opacity-50 animate-ping"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-600"></span>
                        </span>

                        <span>
                            <strong x-text="viewers" class="text-[#45513D] font-semibold"></strong>

                            <span x-text="viewers === 1 ? 'person is' : 'people are'"></span>

                            viewing this artwork now
                        </span>

                    </div>

                    <p class="text-xs text-[#81786D] mt-5 leading-6">
                        For enquiries, custom orders or additional details, feel free to contact us through Instagram or
                        WhatsApp.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- REVIEWS --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">

            <div class="text-center mb-12">
                <p class="text-xs uppercase tracking-[0.3em] text-[#B18A50] mb-3">
                    Customer Experiences
                </p>

                <h2 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl text-[#292522]">
                    Words from Our Customers
                </h2>
            </div>


            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                {{-- REVIEW LIST --}}
                <div>

                    <h3 class="font-['Cormorant_Garamond'] text-2xl text-[#292522] mb-6">
                        Customer Reviews
                    </h3>

                    @forelse($reviews as $review)
                        <div class="border-b border-[#E9DFC9] py-6">

                            <div class="flex justify-between items-start gap-3">

                                <div>
                                    <h4 class="text-sm font-semibold text-[#292522]">
                                        {{ $review->user?->name ?? ($review->guest_name ?? 'Customer') }}
                                    </h4>

                                    <div class="text-[#B18A50] text-sm mt-2">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                    </div>
                                </div>

                                <span class="text-xs text-[#81786D]">
                                    {{ $review->created_at->format('d M Y') }}
                                </span>

                            </div>

                            <p class="text-sm text-[#81786D] leading-7 mt-3">
                                {{ $review->comment }}
                            </p>
                            @if ($review->admin_reply)
                                <div class="mt-5 ml-4 p-4 bg-[#F8F4EC] border-l-4 border-[#B18A50] rounded-r-lg">

                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-sm font-semibold text-[#45513D]">
                                            Response from Canvas Chronicles
                                        </span>

                                        <span class="text-xs text-[#81786D]">
                                            {{ $review->admin_replied_at?->format('d M Y') }}
                                        </span>
                                    </div>

                                    <p class="text-sm text-[#81786D] leading-7">
                                        {{ $review->admin_reply }}
                                    </p>

                                </div>
                            @endif
                        </div>

                    @empty

                        <div class="bg-[#F8F4EC] rounded-xl p-8 text-center">
                            <span class="text-3xl text-[#B18A50]">✦</span>
                            <p class="text-sm text-[#81786D] mt-3">
                                No reviews yet. Be the first to share your experience!
                            </p>
                        </div>
                    @endforelse

                    <div class="mt-6">
                        {{ $reviews->links() }}
                    </div>

                </div>


                {{-- REVIEW FORM --}}
                <div class="bg-[#F8F4EC] rounded-2xl p-6 sm:p-8">

                    <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#292522]">
                        Share Your Experience
                    </h3>

                    <p class="text-xs text-[#81786D] mt-2 mb-7">
                        Your feedback helps us improve and inspires others.
                    </p>

                    <form action="{{ url('/paintings/' . $painting->id . '/reviews') }}" method="POST"
                        class="space-y-5">

                        @csrf

                        @guest
                            <div>
                                <label class="block text-xs text-[#81786D] mb-2">Your Name</label>
                                <input type="text" name="guest_name" value="{{ old('guest_name') }}" required
                                    maxlength="100"
                                    class="w-full bg-white border border-[#E9DFC9] rounded-lg px-4 py-3 text-sm focus:ring-[#B18A50] focus:border-[#B18A50]">
                                @error('guest_name')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs text-[#81786D] mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full bg-white border border-[#E9DFC9] rounded-lg px-4 py-3 text-sm focus:ring-[#B18A50] focus:border-[#B18A50]">
                                @error('email')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endguest

                        <div>
                            <label class="block text-xs text-[#81786D] mb-2">Your Rating</label>

                            <select name="rating" required
                                class="w-full bg-white border border-[#E9DFC9] rounded-lg px-4 py-3 text-sm focus:ring-[#B18A50] focus:border-[#B18A50]">
                                <option value="">Select rating</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                        {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                    </option>
                                @endfor
                            </select>

                            @error('rating')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs text-[#81786D] mb-2">Your Review</label>

                            <textarea name="comment" rows="5" required maxlength="2000"
                                placeholder="Tell us what you think about this artwork..."
                                class="w-full bg-white border border-[#E9DFC9] rounded-lg px-4 py-3 text-sm focus:ring-[#B18A50] focus:border-[#B18A50]">{{ old('comment') }}</textarea>

                            @error('comment')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="w-full bg-[#45513D] text-white py-4 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                            Submit Review
                        </button>

                        <p class="text-[11px] text-[#81786D] leading-5">
                            Reviews are submitted for approval before appearing publicly.
                        </p>

                    </form>

                </div>

            </div>

        </div>
    </section>


    {{-- RELATED PAINTINGS --}}
    @if ($relatedPaintings->count())

        <section class="bg-[#F8F4EC] py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">

                <div class="text-center mb-10">
                    <p class="text-xs uppercase tracking-[0.3em] text-[#B18A50] mb-3">
                        You May Also Love
                    </p>

                    <h2 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl text-[#292522]">
                        Related Artwork
                    </h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-5 sm:gap-7">

                    @foreach ($relatedPaintings as $related)
                        <a href="{{ route('paintings.show', $related) }}" class="group min-w-0">

                            <div class="aspect-[4/5] rounded-xl overflow-hidden bg-[#E9DFC9]">
                                @if ($related->primaryImage)
                                    <img src="{{ asset('storage/' . $related->primaryImage->image_path) }}"
                                        alt="{{ $related->title }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[#B18A50] text-4xl">
                                        ✦
                                    </div>
                                @endif
                            </div>

                            <h3
                                class="font-['Cormorant_Garamond'] text-xl sm:text-2xl text-[#292522] mt-4 group-hover:text-[#45513D]">
                                {{ $related->title }}
                            </h3>

                            <p class="text-sm text-[#45513D] mt-1">
                                Rs. {{ number_format($related->discount_price ?: $related->price, 0) }}
                            </p>

                        </a>
                    @endforeach

                </div>

            </div>
        </section>

    @endif

@endsection
