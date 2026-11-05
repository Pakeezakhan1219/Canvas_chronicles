
@extends('layouts.store')

@section('title', 'The Collection | Canvas Chronicles')

@section('content')

<section class="bg-[#F8F4EC] min-h-screen">

    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12 pt-10 sm:pt-14 pb-20">

        {{-- PAGE HEADING --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-12">

            <div>
                <p class="text-[10px] uppercase tracking-[0.35em] text-[#A7834E] mb-4">
                    Canvas Chronicles / Art Collection
                </p>

                <h1 class="font-['Cormorant_Garamond'] text-5xl sm:text-6xl lg:text-7xl text-[#292522]">
                    The Collection<span class="text-[#B18A50]">.</span>
                </h1>

                <p class="text-sm text-[#81786D] mt-4">
                    Original artworks, thoughtfully created.
                </p>
            </div>

            <div class="sm:text-right">
                <p class="font-['Cormorant_Garamond'] text-3xl text-[#45513D]">
                    {{ $paintings->total() }}
                </p>
                <p class="text-[9px] uppercase tracking-[0.25em] text-[#81786D] mt-1">
                    Artworks
                </p>
            </div>

        </div>


        {{-- MAIN COLLECTION LAYOUT --}}
        <div class="grid grid-cols-1 lg:grid-cols-[230px_minmax(0,1fr)] gap-8 lg:gap-12">


            {{-- LEFT CATEGORY SIDEBAR --}}
            <aside class="lg:border-r border-[#DED4C3] lg:pr-7">

                <div class="lg:sticky lg:top-24">

                    <p class="text-[10px] uppercase tracking-[0.3em] text-[#A7834E] mb-5">
                        Browse By
                    </p>

                    <h2 class="font-['Cormorant_Garamond'] text-3xl text-[#292522] mb-5">
                        Collections
                    </h2>

                    <nav class="flex lg:flex-col gap-2 overflow-x-auto lg:overflow-visible pb-3 lg:pb-0"
                         style="scrollbar-width:none;">

                        {{-- ALL CATEGORIES --}}
                        <a href="{{ route('paintings.index', request()->except(['category', 'page'])) }}"
                           class="shrink-0 flex items-center justify-between gap-3 px-4 py-3 text-xs uppercase tracking-wider transition
                           {{ !request('category') ? 'bg-[#45513D] text-white' : 'text-[#6F675C] hover:bg-[#EEE5D7] hover:text-[#45513D]' }}">

                            <span>All Artworks</span>

                            @if(!request('category'))
                                <span>✦</span>
                            @endif

                        </a>


                        {{-- DYNAMIC CATEGORIES --}}
                        @foreach($categories as $category)

                            <a href="{{ route('paintings.index', array_merge(request()->except(['category', 'page']), ['category' => $category->slug])) }}"
                               class="shrink-0 flex items-center justify-between gap-3 px-4 py-3 text-xs uppercase tracking-wider transition
                               {{ request('category') == $category->slug ? 'bg-[#45513D] text-white' : 'text-[#6F675C] hover:bg-[#EEE5D7] hover:text-[#45513D]' }}">

                                <span>{{ $category->name }}</span>

                                @if(request('category') == $category->slug)
                                    <span>✦</span>
                                @endif

                            </a>

                        @endforeach

                    </nav>


                    {{-- SIDEBAR DECORATION --}}
                    <div class="hidden lg:block mt-10 pt-8 border-t border-[#DED4C3]">

                        <p class="font-['Cormorant_Garamond'] italic text-2xl text-[#80613B]">
                            Art that tells a story.
                        </p>

                        <p class="text-[9px] uppercase tracking-[0.2em] text-[#A69B8B] mt-3">
                            Canvas Chronicles
                        </p>

                    </div>

                </div>

            </aside>


            {{-- RIGHT ARTWORK AREA --}}
            <div class="min-w-0">


                {{-- SEARCH AND FILTERS --}}
                <form action="{{ route('paintings.index') }}"
                      method="GET"
                      class="border-y border-[#DED4C3] py-5 mb-9">

                    {{-- KEEP SELECTED CATEGORY --}}
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="flex flex-col xl:flex-row xl:items-center gap-4">

                        {{-- SEARCH --}}
                        <div class="relative flex-1">

                            <input
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search artworks..."
                                class="w-full bg-transparent border-0 border-b border-[#D8CBB7] px-1 py-3 text-sm text-[#292522] placeholder:text-[#A69B8B] focus:ring-0 focus:border-[#A7834E]"
                            >

                        </div>


                        <div class="flex flex-wrap items-center gap-4">

                            {{-- AVAILABILITY FILTER --}}
                            <select name="availability"
                                    class="bg-transparent border-0 border-b border-[#D8CBB7] py-3 pr-7 text-xs text-[#45513D] focus:ring-0 focus:border-[#A7834E]">

                                <option value="">All Availability</option>

                                <option value="available"
                                    {{ request('availability') == 'available' ? 'selected' : '' }}>
                                    Available
                                </option>

                                <option value="unavailable"
                                    {{ request('availability') == 'unavailable' ? 'selected' : '' }}>
                                    Not Available
                                </option>

                            </select>


                            {{-- SORT --}}
                            <select name="sort"
                                    class="bg-transparent border-0 border-b border-[#D8CBB7] py-3 pr-7 text-xs text-[#45513D] focus:ring-0 focus:border-[#A7834E]">

                                <option value="">Latest</option>

                                <option value="price_low"
                                    {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                    Price: Low to High
                                </option>

                                <option value="price_high"
                                    {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                    Price: High to Low
                                </option>

                                <option value="oldest"
                                    {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                    Oldest First
                                </option>

                            </select>


                            <button type="submit"
                                    class="bg-[#45513D] text-white px-5 py-3 text-[9px] uppercase tracking-[0.15em] hover:bg-[#303B2B] transition">
                                Apply
                            </button>

                            <a href="{{ route('paintings.index', request()->only('category')) }}"
                               class="text-[9px] uppercase tracking-widest text-[#9A8F80] hover:text-[#45513D]">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>


                {{-- COLLECTION TITLE --}}
                <div class="flex items-end justify-between gap-3 mb-8">

                    <div>
                        <p class="text-[9px] uppercase tracking-[0.25em] text-[#A7834E] mb-2">
                            Discover something beautiful
                        </p>

                        <h2 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl text-[#292522]">

                            @if(request('category'))
                                {{ $categories->firstWhere('slug', request('category'))?->name ?? 'Collection' }}
                            @else
                                All Artworks
                            @endif

                        </h2>
                    </div>

                    <p class="text-[10px] text-[#81786D] whitespace-nowrap">
                        {{ $paintings->total() }} results
                    </p>

                </div>


                {{-- ARTWORK GRID --}}
                @if($paintings->count())

                    <div class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-3 gap-x-4 sm:gap-x-7 gap-y-12 sm:gap-y-14">

                        @foreach($paintings as $painting)

                            <article class="group min-w-0">

                                {{-- IMAGE --}}
                                <a href="{{ route('paintings.show', $painting) }}"
                                   class="block relative overflow-hidden bg-[#E9DFC9] aspect-[3/4]">

                                    @if($painting->primaryImage)

                                        <img
                                            src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                            alt="{{ $painting->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                        >

                                    @else

                                        <div class="w-full h-full flex items-center justify-center">
                                            <span class="text-4xl text-[#A7834E]">✦</span>
                                        </div>

                                    @endif


                                    {{-- FEATURED --}}
                                    @if($painting->is_featured)
                                        <span class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-[#F8F4EC] text-[#45513D] px-2.5 py-2 text-[8px] uppercase tracking-wider">
                                            Featured
                                        </span>
                                    @endif


                                    {{-- SALE --}}
                                    @if($painting->discount_price && $painting->discount_price < $painting->price)

                                        <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-[#A7834E] text-white px-2.5 py-2 text-[8px] uppercase tracking-wider">
                                            Sale
                                        </span>

                                    @endif


                                    {{-- AVAILABILITY OVERLAY --}}
                                    @if(!$painting->is_available || $painting->stock <= 0)

                                        <div class="absolute inset-0 bg-[#292522]/35 flex items-center justify-center">

                                            <span class="bg-[#F8F4EC] text-[#292522] px-4 sm:px-5 py-3 text-[8px] sm:text-[9px] tracking-[0.2em] uppercase">
                                                Not Available
                                            </span>

                                        </div>

                                    @endif

                                </a>


                                {{-- ARTWORK DETAILS --}}
                                <div class="pt-4">

                                    <div class="flex items-center justify-between gap-2 mb-2">

                                        <p class="text-[8px] sm:text-[9px] text-[#A7834E] uppercase tracking-wider truncate">
                                            {{ $painting->category->name ?? 'Artwork' }}
                                        </p>

                                        @if($painting->is_available && $painting->stock > 0)

                                            <span class="text-[8px] text-[#718064] uppercase tracking-wider whitespace-nowrap">
                                                Available
                                            </span>

                                        @else

                                            <span class="text-[8px] text-[#A7834E] uppercase tracking-wider whitespace-nowrap">
                                                Sold Out
                                            </span>

                                        @endif

                                    </div>


                                    <a href="{{ route('paintings.show', $painting) }}">

                                        <h3 class="font-['Cormorant_Garamond'] text-xl sm:text-2xl text-[#292522] leading-tight group-hover:text-[#80613B] transition">
                                            {{ $painting->title }}
                                        </h3>

                                    </a>


                                    {{-- PRICE --}}
                                    <div class="flex flex-wrap items-center gap-2 mt-2">

                                        @if($painting->discount_price && $painting->discount_price < $painting->price)

                                            <span class="text-xs text-[#45513D]">
                                                Rs. {{ number_format($painting->discount_price) }}
                                            </span>

                                            <span class="text-[10px] text-[#A69B8B] line-through">
                                                Rs. {{ number_format($painting->price) }}
                                            </span>

                                        @else

                                            <span class="text-xs text-[#45513D]">
                                                Rs. {{ number_format($painting->price) }}
                                            </span>

                                        @endif

                                    </div>


                                    {{-- VIEW ARTWORK --}}
                                    <a href="{{ route('paintings.show', $painting) }}"
                                       class="block text-center mt-4 border border-[#B18A50] text-[#80613B] py-2.5 text-[8px] uppercase tracking-[0.15em] hover:bg-[#45513D] hover:text-white hover:border-[#45513D] transition">

                                        View Artwork

                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>


                    {{-- PAGINATION --}}
                    <div class="mt-16 pt-8 border-t border-[#DED4C3]">
                        {{ $paintings->withQueryString()->links() }}
                    </div>


                @else

                    {{-- EMPTY STATE --}}
                    <div class="py-24 text-center border border-[#DED4C3]">

                        <p class="font-['Cormorant_Garamond'] text-5xl text-[#B18A50] mb-5">
                            ✦
                        </p>

                        <h2 class="font-['Cormorant_Garamond'] text-4xl text-[#292522]">
                            No artworks found.
                        </h2>

                        <p class="text-sm text-[#81786D] mt-3">
                            Try another category or change your filters.
                        </p>

                        <a href="{{ route('paintings.index') }}"
                           class="inline-block mt-7 text-[10px] uppercase tracking-[0.2em] text-[#45513D] border-b border-[#A7834E] pb-2">
                            Explore All Artworks →
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection
