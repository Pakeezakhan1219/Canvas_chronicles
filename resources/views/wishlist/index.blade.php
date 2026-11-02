
@extends('layouts.store')

@section('title', 'My Wishlist | Canvas Chronicles')

@section('content')

{{-- PAGE BANNER --}}
<section class="bg-[#45513D] text-[#F8F4EC]">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-14 sm:py-20 text-center">

        <p class="text-xs uppercase tracking-[0.35em] text-[#E9DFC9] mb-4">
            Your Personal Collection
        </p>

        <h1 class="font-['Cormorant_Garamond'] text-5xl sm:text-6xl md:text-7xl">
            My Wishlist
        </h1>

        <div class="flex justify-center items-center gap-3 mt-5 text-[#D6BC91]">
            <span>✦</span>
            <span class="w-12 h-px bg-[#D6BC91]"></span>
            <span>✦</span>
        </div>

        <p class="text-sm text-[#E9DFC9] mt-5">
            A little place for all the art you love.
        </p>

    </div>
</section>


{{-- WISHLIST CONTENT --}}
<section class="bg-[#F8F4EC] min-h-[60vh] py-12 sm:py-16">

    <div class="max-w-7xl mx-auto px-5 sm:px-8">

        {{-- HEADING --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">

            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-[#B18A50] mb-2">
                    Saved with Love
                </p>

                <h2 class="font-['Cormorant_Garamond'] text-4xl text-[#292522]">
                    Your Favourite Artworks
                </h2>

                <p class="text-sm text-[#81786D] mt-2">
                    {{ $wishlists->count() }} {{ $wishlists->count() === 1 ? 'artwork' : 'artworks' }} saved
                </p>
            </div>

            <a href="{{ route('paintings.index') }}"
               class="text-xs uppercase tracking-widest text-[#45513D] border-b border-[#B18A50] pb-1 hover:text-[#B18A50] w-fit">
                Continue Exploring →
            </a>

        </div>


        {{-- WISHLIST ITEMS --}}
        @if($wishlists->count())

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 sm:gap-x-7 gap-y-9 sm:gap-y-12">

                @foreach($wishlists as $item)

                    @php
                        $painting = $item->painting;
                    @endphp

                    @if($painting)

                        <article class="group min-w-0">

                            {{-- IMAGE --}}
                            <div class="relative aspect-[4/5] rounded-xl overflow-hidden bg-[#E9DFC9]">

                                <a href="{{ route('paintings.show', $painting) }}"
                                   class="block w-full h-full">

                                    @if($painting->primaryImage)
                                        <img
                                            src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                            alt="{{ $painting->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                        >
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-[#B18A50]">
                                            <span class="text-5xl">✦</span>
                                            <span class="text-xs mt-3 text-[#81786D]">Artwork</span>
                                        </div>
                                    @endif

                                </a>


                                {{-- REMOVE BUTTON --}}
                                <form action="{{ url('/wishlist/toggle/' . $painting->id) }}"
                                      method="POST"
                                      class="absolute top-3 right-3">

                                    @csrf

                                    <button type="submit"
                                            aria-label="Remove from wishlist"
                                            title="Remove from wishlist"
                                            class="w-9 h-9 rounded-full bg-white/95 text-[#45513D] flex items-center justify-center text-lg shadow hover:bg-[#45513D] hover:text-white transition">
                                        ×
                                    </button>

                                </form>


                                {{-- SOLD OUT --}}
                                @if(!$painting->is_available || $painting->stock <= 0)
                                    <div class="absolute inset-0 bg-black/35 flex items-center justify-center pointer-events-none">
                                        <span class="bg-white text-[#292522] px-4 py-2 text-[10px] uppercase tracking-widest">
                                            Sold Out
                                        </span>
                                    </div>
                                @endif

                            </div>


                            {{-- DETAILS --}}
                            <div class="pt-4">

                                @if($painting->category)
                                    <p class="text-[10px] sm:text-xs uppercase tracking-[0.18em] text-[#B18A50] mb-2 truncate">
                                        {{ $painting->category->name }}
                                    </p>
                                @endif

                                <a href="{{ route('paintings.show', $painting) }}">
                                    <h3 class="font-['Cormorant_Garamond'] text-xl sm:text-2xl text-[#292522] leading-tight group-hover:text-[#45513D] transition">
                                        {{ $painting->title }}
                                    </h3>
                                </a>


                                {{-- PRICE --}}
                                <div class="flex flex-wrap items-center gap-2 mt-2">

                                    @if($painting->discount_price && $painting->discount_price < $painting->price)

                                        <span class="text-sm font-semibold text-[#45513D]">
                                            Rs. {{ number_format($painting->discount_price, 0) }}
                                        </span>

                                        <span class="text-xs text-[#81786D] line-through">
                                            Rs. {{ number_format($painting->price, 0) }}
                                        </span>

                                    @else

                                        <span class="text-sm font-semibold text-[#45513D]">
                                            Rs. {{ number_format($painting->price, 0) }}
                                        </span>

                                    @endif

                                </div>


                                {{-- ADD TO CART --}}
                                @if($painting->is_available && $painting->stock > 0)

                                    <form action="{{ url('/cart/add/' . $painting->id) }}"
                                          method="POST"
                                          class="mt-4">

                                        @csrf

                                        <input type="hidden" name="quantity" value="1">

                                        <button type="submit"
                                                class="w-full bg-[#45513D] text-white py-3 rounded-lg text-[10px] sm:text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                                            Add to Cart
                                        </button>

                                    </form>

                                @else

                                    <button disabled
                                            class="w-full mt-4 bg-[#E9DFC9] text-[#81786D] py-3 rounded-lg text-[10px] sm:text-xs uppercase tracking-widest cursor-not-allowed">
                                        Unavailable
                                    </button>

                                @endif

                            </div>

                        </article>

                    @endif

                @endforeach

            </div>

        @else

            {{-- EMPTY WISHLIST --}}
            <div class="bg-white border border-[#E9DFC9] rounded-2xl text-center px-5 py-16 sm:py-24">

                <div class="w-20 h-20 rounded-full bg-[#F8F4EC] flex items-center justify-center mx-auto">
                    <span class="text-4xl text-[#B18A50]">♡</span>
                </div>

                <h3 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl text-[#292522] mt-7">
                    Your Wishlist is Empty
                </h3>

                <p class="text-sm text-[#81786D] max-w-md mx-auto mt-3 leading-7">
                    You haven't saved any paintings yet.
                    Explore our collection and keep the artworks you love close to your heart.
                </p>

                <a href="{{ route('paintings.index') }}"
                   class="inline-block mt-8 bg-[#45513D] text-white px-8 py-4 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                    Discover Paintings
                </a>

            </div>

        @endif

    </div>

</section>

@endsection
