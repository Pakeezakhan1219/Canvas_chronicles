
@extends('layouts.store')

@section('title', 'Explore Paintings | Canvas Chronicles')

@section('content')

{{-- PAGE HERO --}}
<section class="relative overflow-hidden bg-[#45513D] text-[#F8F4EC]">
    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(#E9DFC9 1px, transparent 1px); background-size: 22px 22px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-24 text-center">
        <p class="font-['DM_Sans'] text-xs tracking-[0.35em] uppercase text-[#E9DFC9] mb-5">
            The Art Collection
        </p>

        <h1 class="font-['Cormorant_Garamond'] text-5xl sm:text-6xl md:text-7xl font-medium">
            Discover Timeless Art
        </h1>

        <p class="mt-5 max-w-xl mx-auto text-sm sm:text-base leading-7 text-[#E9DFC9]">
            Explore a curated collection of handcrafted paintings,
            created to bring beauty, character and meaning into your space.
        </p>

        <div class="mt-7 flex justify-center items-center gap-3 text-[#D6BC91]">
            <span>✦</span>
            <span class="w-12 h-px bg-[#D6BC91]"></span>
            <span>✦</span>
        </div>
    </div>
</section>


{{-- COLLECTION --}}
<section class="bg-[#F8F4EC] min-h-screen py-12 sm:py-16">

    <div class="max-w-7xl mx-auto px-5 sm:px-8">

        {{-- SECTION HEADING --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-9">
            <div>
                <p class="text-[#B18A50] uppercase tracking-[0.25em] text-xs mb-2">
                    Find your favourite
                </p>

                <h2 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl text-[#292522]">
                    Our Paintings
                </h2>

                <p class="text-sm text-[#81786D] mt-2">
                    {{ $paintings->total() }} beautiful creations
                </p>
            </div>

            <a href="{{ route('paintings.index') }}"
               class="text-sm text-[#45513D] underline underline-offset-4 hover:text-[#B18A50]">
                View all paintings
            </a>
        </div>


        {{-- FILTERS --}}
        <form action="{{ route('paintings.index') }}" method="GET"
              class="bg-white border border-[#E9DFC9] rounded-2xl p-4 sm:p-5 mb-10">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- SEARCH --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs uppercase tracking-wider text-[#81786D] mb-2">
                        Search artwork
                    </label>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by painting name..."
                        class="w-full rounded-lg border border-[#E9DFC9] bg-[#F8F4EC] px-4 py-3 text-sm text-[#292522] focus:border-[#B18A50] focus:ring-1 focus:ring-[#B18A50] outline-none"
                    >
                </div>

                {{-- CATEGORY --}}
                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#81786D] mb-2">
                        Category
                    </label>

                    <select name="category"
                            class="w-full rounded-lg border border-[#E9DFC9] bg-[#F8F4EC] px-3 py-3 text-sm text-[#292522] focus:border-[#B18A50] outline-none">

                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}"
                                {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- SORT --}}
                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#81786D] mb-2">
                        Sort by
                    </label>

                    <select name="sort"
                            class="w-full rounded-lg border border-[#E9DFC9] bg-[#F8F4EC] px-3 py-3 text-sm text-[#292522] focus:border-[#B18A50] outline-none">

                        <option value="">Latest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                            Price: Low to High
                        </option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                            Price: High to Low
                        </option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                            Oldest First
                        </option>
                    </select>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-5">
                <button type="submit"
                        class="bg-[#45513D] text-white px-7 py-3 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                    Apply Filters
                </button>

                <a href="{{ route('paintings.index') }}"
                   class="border border-[#B18A50] text-[#80613B] px-7 py-3 rounded-lg text-xs uppercase tracking-widest hover:bg-[#F8F4EC] transition">
                    Reset
                </a>
            </div>

        </form>


        {{-- PAINTING GRID --}}
        @if($paintings->count())

            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-4 sm:gap-x-7 gap-y-9 sm:gap-y-12">

                @foreach($paintings as $painting)

                    <article class="group min-w-0">

                        {{-- IMAGE --}}
                        <a href="{{ route('paintings.show', $painting) }}"
                           class="block relative aspect-[4/5] overflow-hidden bg-[#E9DFC9] rounded-xl">

                            @if($painting->primaryImage)
                                <img
                                    src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                    alt="{{ $painting->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-[#81786D]">
                                    <span class="text-4xl">✦</span>
                                    <span class="text-xs mt-2">Artwork image</span>
                                </div>
                            @endif

                            {{-- FEATURED LABEL --}}
                            @if($painting->is_featured)
                                <span class="absolute top-3 left-3 bg-[#45513D] text-white text-[9px] sm:text-[10px] uppercase tracking-widest px-3 py-2 rounded-full">
                                    Featured
                                </span>
                            @endif

                            {{-- DISCOUNT --}}
                            @if($painting->discount_price && $painting->discount_price < $painting->price)
                                <span class="absolute top-3 right-3 bg-[#B18A50] text-white text-[9px] sm:text-[10px] px-3 py-2 rounded-full">
                                    Sale
                                </span>
                            @endif

                            {{-- SOLD OUT --}}
                            @if(!$painting->is_available || $painting->stock <= 0)
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                    <span class="bg-white text-[#292522] px-5 py-2 text-xs uppercase tracking-widest">
                                        Sold Out
                                    </span>
                                </div>
                            @endif

                        </a>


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

                            <a href="{{ route('paintings.show', $painting) }}"
                               class="inline-flex items-center gap-2 mt-4 text-[10px] sm:text-xs uppercase tracking-widest text-[#80613B] border-b border-[#B18A50] pb-1 hover:text-[#45513D]">
                                Explore Artwork <span>→</span>
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>


            {{-- PAGINATION --}}
            <div class="mt-14">
                {{ $paintings->withQueryString()->links() }}
            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="text-center py-24 bg-white border border-[#E9DFC9] rounded-2xl">

                <span class="text-5xl text-[#B18A50]">✦</span>

                <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#292522] mt-5">
                    No Paintings Found
                </h3>

                <p class="text-sm text-[#81786D] mt-3 px-5">
                    We couldn't find any artwork matching your search.
                    Try another category or search term.
                </p>

                <a href="{{ route('paintings.index') }}"
                   class="inline-block mt-7 bg-[#45513D] text-white px-7 py-3 rounded-lg text-xs uppercase tracking-widest hover:bg-[#343E2F] transition">
                    Explore All Paintings
                </a>

            </div>

        @endif

    </div>

</section>

@endsection
