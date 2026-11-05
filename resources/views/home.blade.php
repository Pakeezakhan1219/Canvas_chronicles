@extends('layouts.store')

@section('title', 'Canvas Chronicles | Art That Tells a Story')

@section('content')

    {{-- HERO --}}
    <section class="bg-[#EEE5D7] overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-12 lg:py-16">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">

                <div class="text-center lg:text-left">
                    <p class="text-[#80613B] uppercase tracking-[.3em] text-[10px] font-semibold mb-5">
                        Art • Faith • Creativity
                    </p>

                    <h1 class="serif text-5xl sm:text-6xl lg:text-7xl xl:text-8xl leading-[.95] text-[#292522]">
                        Art that
                        <span class="block italic text-[#45513D]">speaks to</span>
                        your soul.
                    </h1>

                    <p class="mt-6 text-sm sm:text-base text-[#81786D] leading-7 max-w-md mx-auto lg:mx-0">
                        Discover beautiful paintings, meaningful calligraphy and
                        artistic creations made to bring elegance and inspiration
                        into your space.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start mt-8">
                        <a href="{{ route('paintings.index') }}"
                            class="gold-button px-8 py-4 text-xs uppercase tracking-[.16em]">
                            Explore Our Art →
                        </a>

                        <a href="#about" class="outline-button px-8 py-4 text-xs uppercase tracking-[.16em]">
                            Our Story
                        </a>
                    </div>

                    <div class="mt-10 flex items-center justify-center lg:justify-start gap-4">
                        <div class="w-12 h-px bg-[#B18A50]"></div>
                        <p class="script text-3xl text-[#80613B]">Made with love</p>
                        <div class="w-12 h-px bg-[#B18A50]"></div>
                    </div>
                </div>

                {{-- HERO IMAGE --}}
                <div class="relative max-w-xl mx-auto w-full">
                    <div class="absolute -top-5 -right-5 w-40 h-40 rounded-full bg-[#B18A50]/20 blur-3xl"></div>

                    <div class="relative bg-[#F8F4EC] p-3 sm:p-5 shadow-2xl rotate-1">
                        <div class="border border-[#B18A50]/60 p-2 sm:p-3">
                            <div class="aspect-[5/4] overflow-hidden">
                                <img src="{{ asset('images/hero-artwork.png') }}"
                                    alt="Landscape artwork in an elegant artistic interior"
                                    class="w-full h-full object-cover">
                            </div>

                            <div class="text-center py-4">
                                <p class="script text-3xl sm:text-4xl text-[#45513D]">
                                    Canvas Chronicles
                                </p>
                                <p class="uppercase tracking-[.3em] text-[9px] text-[#80613B] mt-2">
                                    Art with a story
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-5 -left-3 sm:-left-6 bg-[#45513D] text-white px-5 py-4 shadow-lg">
                        <p class="script text-2xl sm:text-3xl">A little art,</p>
                        <p class="text-[9px] uppercase tracking-[.2em] text-white/75">
                            A lot of meaning
                        </p>
                    </div>
                </div>

            </div>
        </div>
        <div class="h-1 bg-gradient-to-r from-transparent via-[#B18A50] to-transparent"></div>
    </section>


    {{-- BRAND PROMISE --}}
    <section class="bg-[#45513D] text-white">
        <div class="max-w-7xl mx-auto px-5 py-7 grid sm:grid-cols-3 gap-6 text-center">
            <div>
                <p class="serif text-2xl text-[#E6C995]">Unique Creations</p>
                <p class="text-[10px] uppercase tracking-[.16em] text-white/65 mt-1">
                    Art with its own identity
                </p>
            </div>

            <div class="sm:border-x border-white/25">
                <p class="serif text-2xl text-[#E6C995]">Made with Care</p>
                <p class="text-[10px] uppercase tracking-[.16em] text-white/65 mt-1">
                    Details that matter
                </p>
            </div>

            <div>
                <p class="serif text-2xl text-[#E6C995]">Meaningful Beauty</p>
                <p class="text-[10px] uppercase tracking-[.16em] text-white/65 mt-1">
                    Bring inspiration home
                </p>
            </div>
        </div>
    </section>


    {{-- FEATURED ARTWORK --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[#80613B] uppercase tracking-[.25em] text-[10px] font-semibold mb-3">
                Handpicked for you
            </p>
            <h2 class="serif text-4xl sm:text-5xl">
                Featured <span class="italic text-[#45513D]">Artwork</span>
            </h2>
            <p class="text-sm text-[#81786D] mt-3 max-w-lg mx-auto leading-6">
                Explore some of our special creations, selected to inspire
                and add character to your surroundings.
            </p>
        </div>

        @if ($featuredPaintings->count())
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach ($featuredPaintings as $painting)
                    <article class="group bg-white/50 border border-[#E7DDCE]">
                        <a href="{{ route('paintings.show', $painting) }}"
                            class="block relative aspect-[4/5] bg-[#EEE5D7] overflow-hidden">

                            @if ($painting->primaryImage)
                                <img src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                    alt="{{ $painting->primaryImage->alt_text ?: $painting->title }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="serif text-xl text-[#80613B]">Canvas Chronicles</span>
                                </div>
                            @endif

                            <span
                                class="absolute top-2 left-2 bg-[#F8F4EC] text-[#45513D] px-2.5 py-1.5 text-[8px] uppercase tracking-wider">
                                Featured
                            </span>

                            @if ($painting->discount_price)
                                <span
                                    class="absolute top-2 right-2 bg-[#45513D] text-white px-2 py-1.5 text-[8px] uppercase">
                                    Special Price
                                </span>
                            @endif
                        </a>

                        <div class="p-3 sm:p-4">
                            <p class="text-[9px] uppercase tracking-[.15em] text-[#A18A6A] mb-1">
                                {{ $painting->category->name ?? 'Artwork' }}
                            </p>

                            <a href="{{ route('paintings.show', $painting) }}">
                                <h3 class="serif text-lg sm:text-xl line-clamp-1 group-hover:text-[#45513D] transition">
                                    {{ $painting->title }}
                                </h3>
                            </a>

                            <div class="flex flex-wrap gap-2 mt-2 text-xs">
                                @if ($painting->discount_price)
                                    <span class="font-semibold">
                                        Rs. {{ number_format($painting->discount_price) }}
                                    </span>
                                    <span class="text-[#A49A8E] line-through">
                                        Rs. {{ number_format($painting->price) }}
                                    </span>
                                @else
                                    <span class="font-semibold">
                                        Rs. {{ number_format($painting->price) }}
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('paintings.show', $painting) }}"
                                class="block text-center mt-4 border border-[#B18A50] text-[#80613B] py-2.5 text-[9px] uppercase tracking-[.15em] hover:bg-[#45513D] hover:text-white hover:border-[#45513D] transition">
                                View Artwork
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-[#EEE5D7]/50 border border-[#E7DDCE]">
                <p class="serif text-2xl text-[#80613B]">Beautiful things are on their way.</p>
                <p class="text-sm text-[#81786D] mt-2">Our featured artwork will appear here soon.</p>
            </div>
        @endif

        <div class="text-center mt-9">
            <a href="{{ route('paintings.index') }}"
                class="gold-button inline-block px-9 py-4 text-xs uppercase tracking-[.16em]">
                View All Artwork →
            </a>
        </div>
    </section>


    
{{-- COLLECTIONS --}}
<section class="bg-[#EEE5D7] py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">

        {{-- Heading --}}
        <div class="flex items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-[#80613B] uppercase tracking-[.25em] text-[10px] font-semibold mb-3">
                    Find your inspiration
                </p>

                <h2 class="serif text-4xl sm:text-5xl">
                    Explore Our <span class="italic text-[#45513D]">Collections</span>
                </h2>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex gap-2 shrink-0">
                <button
                    type="button"
                    onclick="scrollCategories(-1)"
                    class="w-10 h-10 border border-[#B18A50] text-[#80613B] hover:bg-[#45513D] hover:text-white transition flex items-center justify-center"
                    aria-label="Previous categories">
                    ←
                </button>

                <button
                    type="button"
                    onclick="scrollCategories(1)"
                    class="w-10 h-10 bg-[#45513D] text-white hover:bg-[#303B2B] transition flex items-center justify-center"
                    aria-label="Next categories">
                    →
                </button>
            </div>
        </div>

        @if ($categories->count())

            {{-- Horizontal Categories --}}
            <div
                id="categoriesSlider"
                class="flex gap-4 sm:gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4"
                style="scrollbar-width: none;">

                @foreach ($categories as $category)

                    <a href="{{ route('paintings.index', ['category' => $category->slug]) }}"
                       class="group text-center shrink-0 snap-start w-[42%] sm:w-[28%] md:w-[22%] lg:w-[16%]">

                        <div class="aspect-square bg-[#F8F4EC] overflow-hidden border border-[#D9C9B2] group-hover:border-[#B18A50] transition">

                            @if ($category->image)

                                <img
                                    src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            @else

                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="serif text-3xl text-[#B18A50]">
                                        {{ strtoupper(substr($category->name, 0, 1)) }}
                                    </span>
                                </div>

                            @endif

                        </div>

                        <h3 class="serif text-lg sm:text-xl mt-3 group-hover:text-[#45513D] transition">
                            {{ $category->name }}
                        </h3>

                    </a>

                @endforeach

            </div>

            <p class="text-center text-[10px] uppercase tracking-[.2em] text-[#80613B] mt-4">
                ← Explore more collections →
            </p>

        @else

            <p class="text-center text-sm text-[#81786D]">
                Our collections will be available soon.
            </p>

        @endif

    </div>
</section>

{{-- CATEGORY SLIDER SCRIPT --}}
<script>
    function scrollCategories(direction) {
        const slider = document.getElementById('categoriesSlider');

        if (!slider) return;

        slider.scrollBy({
            left: direction * slider.clientWidth * 0.8,
            behavior: 'smooth'
        });
    }
</script>


    {{-- LATEST CREATIONS + ABOUT --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-8 py-16 sm:py-20">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-10 items-stretch">

            {{-- Latest paintings --}}
            <div>
                <div class="flex items-end justify-between gap-3 mb-7">
                    <div>
                        <p class="text-[#80613B] uppercase tracking-[.25em] text-[10px] font-semibold mb-2">
                            Fresh from our studio
                        </p>
                        <h2 class="serif text-4xl sm:text-5xl">
                            Latest <span class="italic text-[#45513D]">Creations</span>
                        </h2>
                    </div>

                    <a href="{{ route('paintings.index') }}"
                        class="text-[9px] uppercase tracking-wider text-[#80613B] border-b border-[#B18A50] pb-1 whitespace-nowrap">
                        View all →
                    </a>
                </div>

                @if ($latestPaintings->count())
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($latestPaintings->take(4) as $painting)
                            <a href="{{ route('paintings.show', $painting) }}" class="group">
                                <div class="aspect-[4/5] overflow-hidden bg-[#EEE5D7]">
                                    @if ($painting->primaryImage)
                                        <img src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                            alt="{{ $painting->primaryImage->alt_text ?: $painting->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <span class="serif text-lg text-[#80613B]">Artwork</span>
                                        </div>
                                    @endif
                                </div>

                                <p class="text-[9px] uppercase tracking-wider text-[#A18A6A] mt-2">
                                    {{ $painting->category->name ?? 'Artwork' }}
                                </p>
                                <h3 class="serif text-lg line-clamp-1 group-hover:text-[#45513D]">
                                    {{ $painting->title }}
                                </h3>
                                <p class="text-xs font-semibold mt-1">
                                    Rs. {{ number_format($painting->discount_price ?? $painting->price) }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#81786D] py-8">New creations coming soon.</p>
                @endif
            </div>

            {{-- About artist --}}
            <div id="about" class="bg-[#45513D] text-[#F8F4EC] flex flex-col sm:flex-row overflow-hidden">
                <div class="sm:w-2/5 min-h-[250px] relative">
                    <img src="{{ asset('images/logo.png') }}" alt="Canvas Chronicles logo"
                        class="absolute inset-0 w-full h-full object-contain p-10 sm:p-12">
                </div>

                <div class="sm:w-3/5 p-7 sm:p-9 flex flex-col justify-center">
                    <p class="text-[#D5B77E] uppercase tracking-[.25em] text-[10px] mb-4">
                        A little about us
                    </p>

                    <h2 class="serif text-3xl sm:text-4xl leading-tight">
                        More than art.
                        <span class="block italic text-[#E6C995]">
                            A story on every canvas.
                        </span>
                    </h2>

                    <p class="text-white/75 text-xs sm:text-sm leading-7 mt-5">
                        At Canvas Chronicles, we believe that art is more than
                        decoration. It is an expression of creativity, emotion,
                        inspiration and meaning.
                    </p>

                    <p class="text-white/75 text-xs sm:text-sm leading-7 mt-3">
                        Our collection brings together artistic creations and
                        meaningful designs that make your personal space feel
                        more beautiful and special.
                    </p>

                    <a href="{{ route('paintings.index') }}"
                        class="inline-block self-start mt-6 border border-[#D5B77E] text-[#E6C995] px-6 py-3 text-[9px] uppercase tracking-[.15em] hover:bg-[#F8F4EC] hover:text-[#45513D] transition">
                        Discover Our Collection
                    </a>
                </div>
            </div>

        </div>
    </section>


    {{-- INSTAGRAM --}}
    <section class="bg-[#EEE5D7] py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex justify-center items-center"></div>

                {{-- Instagram --}}
                <div class="text-center ">
                    <p class="script text-3xl text-[#80613B]">
                        Follow our creative journey
                    </p>

                    <h2 class="serif text-3xl sm:text-4xl mt-2">
                        Find Us on <span class="italic text-[#45513D]">Instagram</span>
                    </h2>

                    <p class="text-sm text-[#81786D] mt-3 leading-7 max-w-md mx-auto ">
                        Explore our latest creations, behind-the-scenes moments
                        and artistic inspiration.
                    </p>

                    <a href="https://www.instagram.com/canvas_chronicles_k41/" target="_blank" rel="noopener noreferrer"
                        class="inline-block mt-6 bg-[#45513D] text-white px-7 py-3.5 text-[10px] uppercase tracking-[.15em] hover:bg-[#303B2B] transition">
                        @canvas_chronicles_k41 ↗
                    </a>
                </div>

            </div>
        </div>
    </section>
  
{{-- CUSTOMER FAQ SECTION --}}
<section id="faq" class="bg-[#F8F4EC] py-20 sm:py-24">
    <div class="max-w-4xl mx-auto px-5 sm:px-8">

        {{-- HEADING --}}
        <div class="text-center mb-12">
            <p class="text-[#B18A50] uppercase tracking-[0.3em] text-xs mb-4">
                Here to Help
            </p>

            <h2 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl md:text-6xl text-[#292522]">
                Frequently Asked Questions
            </h2>

            <p class="text-sm sm:text-base text-[#81786D] mt-4 max-w-xl mx-auto leading-7">
                Everything you need to know about our paintings,
                ordering process and delivery.
            </p>

            <div class="flex justify-center items-center gap-3 mt-6 text-[#B18A50]">
                <span class="w-10 h-px bg-[#B18A50]"></span>
                <span>✦</span>
                <span class="w-10 h-px bg-[#B18A50]"></span>
            </div>
        </div>

        {{-- FAQ ACCORDION --}}
        @if($faqs->isNotEmpty())

            <div class="space-y-4">
                @foreach($faqs as $faq)
                    <details class="group bg-white border border-[#E9DFC9] rounded-xl overflow-hidden">

                        <summary class="flex items-center justify-between gap-5 cursor-pointer list-none px-5 sm:px-7 py-5">

                            <span class="font-['Cormorant_Garamond'] text-xl sm:text-2xl text-[#292522]">
                                {{ $faq->question }}
                            </span>

                            <span class="flex-shrink-0 w-8 h-8 rounded-full border border-[#B18A50] text-[#80613B] flex items-center justify-center text-xl transition-transform duration-300 group-open:rotate-45">
                                +
                            </span>

                        </summary>

                        <div class="px-5 sm:px-7 pb-6">
                            <div class="border-t border-[#E9DFC9] pt-4">
                                <p class="text-sm sm:text-base text-[#81786D] leading-7 whitespace-pre-line">
                                    {{ $faq->answer }}
                                </p>
                            </div>
                        </div>

                    </details>
                @endforeach
            </div>

        @else

            <div class="text-center bg-white border border-[#E9DFC9] rounded-xl p-8">
                <p class="text-[#81786D] text-sm">
                    Have a question? Our team is happy to help.
                </p>
                <a href="{{ route('chat.index') }}"
                   class="inline-block mt-4 text-[#80613B] border-b border-[#B18A50] pb-1 text-xs uppercase tracking-widest">
                    Chat with Us →
                </a>
            </div>

        @endif


    </div>
</section>


@endsection
