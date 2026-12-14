
@extends('layouts.store')

@section('title', 'The Collection | Canvas Chronicles')

@section('content')

<style>
    .collection-carousel[data-ready] {
        --carousel-padding: 1.75rem;
        --carousel-image-half-height: min(36.25cqi, 11.25rem);
        position: relative;
        container-type: inline-size;
        border: 1px solid #ded4c3;
        border-radius: 1rem;
        background: radial-gradient(ellipse at 50% 26%, #fffcf6 0%, #f4ecdf 59%, #eee4d4 100%);
        padding-bottom: .85rem;
    }

    .collection-carousel__controls[hidden] {
        display: none;
    }

    .collection-carousel[data-wide] {
        --carousel-image-half-height: min(22.5cqi, 11.25rem);
    }

    .collection-carousel__viewport {
        min-width: 0;
    }

    .collection-carousel[data-ready] .collection-carousel__viewport {
        --carousel-spacing: 84%;
        --carousel-outer-spacing: 157%;
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
        justify-items: center;
        align-items: start;
        overflow: hidden;
        padding: var(--carousel-padding) 0 .35rem;
        perspective: 1050px;
        touch-action: pan-y pinch-zoom;
    }

    .collection-carousel[data-ready] .collection-carousel__slide {
        grid-area: 1 / 1;
        width: min(58%, 18rem);
        min-width: 0;
        opacity: 0;
        pointer-events: none;
        transform: translateX(calc(var(--slide-direction, 0) * var(--carousel-spacing)))
            translateZ(-240px) rotateY(calc(var(--slide-direction, 0) * -34deg));
        transition: transform .55s cubic-bezier(.22, .7, .25, 1), opacity .38s ease;
    }

    .collection-carousel[data-ready] .collection-carousel__slide[data-state="current"] {
        z-index: 2;
        opacity: 1;
        pointer-events: auto;
        transform: translateX(0) translateZ(0) rotateY(0);
    }

    .collection-carousel[data-ready] .collection-carousel__slide[data-state="neighbor"] {
        z-index: 1;
        opacity: .78;
        transform: translateX(calc(var(--slide-direction) * var(--carousel-spacing)))
            translateZ(-135px) rotateY(calc(var(--slide-direction) * -29deg));
    }

    .collection-carousel[data-ready][data-wide] .collection-carousel__slide {
        width: min(36%, 18rem);
    }

    .collection-carousel[data-ready] .collection-carousel__slide[data-state="outer"] {
        opacity: .54;
        transform: translateX(calc(var(--slide-direction) * var(--carousel-outer-spacing)))
            translateZ(-240px) rotateY(calc(var(--slide-direction) * -36deg));
    }

    .collection-carousel[data-ready] .collection-carousel__slide[data-skip-transition] {
        transition: none;
    }

    .collection-carousel[data-ready] .collection-carousel__slide > a:first-child {
        aspect-ratio: 4 / 5;
        padding: .42rem;
        background: #fffbf3;
        box-shadow: 0 16px 26px -13px rgb(41 37 34 / .36);
        border: 1px solid #d8c9b2;
    }

    .collection-carousel[data-ready] .collection-carousel__slide img {
        object-fit: contain;
        background: #efe6d6;
    }

    .collection-carousel[data-ready] .collection-carousel__details {
        text-align: center;
    }

    .collection-carousel[data-ready] .collection-carousel__details > div {
        justify-content: center;
    }

    .collection-carousel[data-ready] .collection-carousel__details > a:last-child {
        width: fit-content;
        margin: .8rem auto 0;
        padding-inline: 1rem;
    }

    .collection-carousel__arrow {
        position: absolute;
        z-index: 3;
        top: calc(var(--carousel-padding) + var(--carousel-image-half-height));
        transform: translateY(-50%);
        display: grid;
        place-items: center;
        width: 2.75rem;
        height: 2.75rem;
        border: 1px solid #d7c9b3;
        border-radius: 50%;
        background: #fffcf6;
        color: #45513d;
        font-size: 1.15rem;
        box-shadow: 0 3px 12px rgb(41 37 34 / .1);
        cursor: pointer;
    }

    .collection-carousel__arrow:hover {
        background: #45513d;
        color: #fff;
        border-color: #45513d;
    }

    .collection-carousel__arrow--previous {
        left: clamp(.4rem, 2.3%, 1.4rem);
    }

    .collection-carousel__arrow--next {
        right: clamp(.4rem, 2.3%, 1.4rem);
    }

    .collection-carousel[data-ready] .collection-carousel__slide:not([data-state="current"]) .collection-carousel__details {
        visibility: hidden;
    }

    .collection-carousel[data-ready] .collection-carousel__slide img {
        -webkit-user-drag: none;
    }

    .collection-carousel__viewport:focus-visible,
    .collection-carousel__controls button:focus-visible {
        outline: 2px solid #45513d;
        outline-offset: 3px;
    }

    @media (max-width: 639px) {
        .collection-carousel[data-ready] {
            --carousel-padding: 1rem;
            --carousel-image-half-height: min(41.25cqi, 11.25rem);
        }

        .collection-carousel[data-ready] .collection-carousel__viewport {
            --carousel-spacing: 65%;
            --carousel-outer-spacing: 117%;
        }

        .collection-carousel[data-ready] .collection-carousel__slide {
            width: min(66%, 18rem);
        }

        .collection-carousel[data-ready][data-wide] {
            --carousel-image-half-height: min(31.875cqi, 11.25rem);
        }

        .collection-carousel[data-ready][data-wide] .collection-carousel__slide {
            width: min(51%, 18rem);
        }

        .collection-carousel[data-ready] .collection-carousel__slide > a:first-child {
            padding: .28rem;
        }

        .collection-carousel__arrow {
            width: 2.5rem;
            height: 2.5rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .collection-carousel[data-ready] .collection-carousel__slide {
            transition: none;
        }

        .collection-carousel[data-ready] .collection-carousel__slide img {
            transition: none;
        }
    }
</style>

<section class="bg-[#F8F4EC] min-h-screen">

    <div class="max-w-[1500px] mx-auto px-5 sm:px-8 lg:px-12 pt-10 sm:pt-14 pb-20">

        {{-- PAGE HEADING --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-8">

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
                    {{ $paintings->count() }}
                </p>
                <p class="text-[9px] uppercase tracking-[0.25em] text-[#81786D] mt-1">
                    Artworks
                </p>
            </div>

        </div>


        <div class="min-w-0">

            {{-- SEARCH AND FILTERS --}}
            <form action="{{ route('paintings.index') }}"
                  method="GET"
                  class="border-y border-[#DED4C3] py-4 mb-6">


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

                        <select name="category" aria-label="Category"
                                class="max-w-full bg-transparent border-0 border-b border-[#D8CBB7] py-3 pr-7 text-xs text-[#45513D] focus:ring-0 focus:border-[#A7834E]">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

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
            <div class="flex items-end justify-between gap-3 mb-5">

                <div>


                    <h2 class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl text-[#292522]">

                        @if(request('category'))
                            {{ $categories->firstWhere('slug', request('category'))?->name ?? 'Collection' }}
                        @else
                            All Artworks
                        @endif

                    </h2>
                </div>

                <p class="text-[10px] text-[#81786D] whitespace-nowrap">
                    {{ $paintings->count() }} results
                </p>

            </div>


            {{-- ARTWORK CAROUSEL --}}
            @if($paintings->count())

                <div id="collection-carousel"
                     class="collection-carousel mx-auto max-w-[64rem]"
                     role="region"
                     aria-label="Artwork gallery">
                    <div class="collection-carousel__viewport grid grid-cols-2 xl:grid-cols-3 gap-x-4 sm:gap-x-7 gap-y-12 sm:gap-y-14"
                         aria-label="Artwork slides">

                        @foreach($paintings as $painting)

                            <article class="collection-carousel__slide group min-w-0">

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
                                <div class="collection-carousel__details pt-4">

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

                    <div class="collection-carousel__controls mt-3 text-center" hidden>
                        <button type="button" data-carousel-previous aria-label="Previous artwork"
                                class="collection-carousel__arrow collection-carousel__arrow--previous">
                            <span aria-hidden="true">←</span>
                        </button>
                        <button type="button" data-carousel-next aria-label="Next artwork"
                                class="collection-carousel__arrow collection-carousel__arrow--next">
                            <span aria-hidden="true">→</span>
                        </button>
                        <span data-carousel-status role="status" aria-atomic="true"
                              class="text-xs tabular-nums tracking-wider text-[#6F675C]"></span>
                    </div>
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

</section>

<script>
    (() => {
        const carousel = document.getElementById('collection-carousel');
        if (!carousel) return;

        const viewport = carousel.querySelector('.collection-carousel__viewport');
        const slides = Array.from(viewport.querySelectorAll('.collection-carousel__slide'));
        if (!slides.length) return;

        const controls = carousel.querySelector('.collection-carousel__controls');
        const status = carousel.querySelector('[data-carousel-status]');
        carousel.toggleAttribute('data-wide', slides.length >= 4);
        let current = 0;
        let repeatedEdge = null;

        function updateSlides(step = 0) {
            const focusedSlide = slides[current];
            if (step && focusedSlide.contains(document.activeElement)) {
                viewport.focus({ preventScroll: true });
            }
            current = (current + step + slides.length) % slides.length;

            slides.forEach((slide, index) => {
                let offset = (index - current + slides.length) % slides.length;
                if (offset > slides.length / 2) offset -= slides.length;

                const direction = Math.sign(offset);
                const previousDirection = Number(slide.style.getPropertyValue('--slide-direction'));
                const currentSlide = offset === 0;
                slide.toggleAttribute('data-skip-transition', previousDirection * direction < 0);
                slide.style.setProperty('--slide-direction', direction);
                slide.dataset.state = ['current', 'neighbor', 'outer'][Math.abs(offset)] ?? 'hidden';
                slide.inert = !currentSlide;
                slide.setAttribute('aria-hidden', String(!currentSlide));
            });

            // Four paintings can fill five visual positions by repeating the far edge.
            if (slides.length === 4) {
                const opposite = (current + 2) % slides.length;
                const edge = slides[opposite].cloneNode(true);
                edge.style.setProperty('--slide-direction', -1);
                edge.setAttribute('data-skip-transition', '');
                edge.inert = true;
                edge.setAttribute('aria-hidden', 'true');
                if (repeatedEdge) {
                    repeatedEdge.replaceWith(edge);
                } else {
                    viewport.append(edge);
                }
                repeatedEdge = edge;
            }

            status.textContent = `${current + 1} / ${slides.length}`;
        }

        updateSlides();
        carousel.dataset.ready = '';
        if (slides.length < 2) return;

        viewport.tabIndex = 0;
        controls.hidden = false;

        controls.querySelector('[data-carousel-previous]').addEventListener('click', () => updateSlides(-1));
        controls.querySelector('[data-carousel-next]').addEventListener('click', () => updateSlides(1));

        carousel.addEventListener('keydown', (event) => {
            if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                updateSlides(event.key === 'ArrowRight' ? 1 : -1);
            }
        });

        let wheelTimer;
        let wheelDistance = 0;
        let wheelMoved = false;

        viewport.addEventListener('wheel', (event) => {
            if (event.ctrlKey || event.metaKey) return;
            const horizontal = event.shiftKey ? event.deltaX || event.deltaY : event.deltaX;
            if (!horizontal || (!event.shiftKey && Math.abs(horizontal) <= Math.abs(event.deltaY))) return;

            event.preventDefault();
            window.clearTimeout(wheelTimer);
            wheelTimer = window.setTimeout(() => {
                wheelDistance = 0;
                wheelMoved = false;
            }, 170);

            if (wheelMoved) return;
            const units = event.deltaMode === 1 ? 16 : event.deltaMode === 2 ? viewport.clientWidth : 1;
            wheelDistance += horizontal * units;
            if (Math.abs(wheelDistance) < 24) return;

            updateSlides(Math.sign(wheelDistance));
            wheelMoved = true;
        }, { passive: false });

        let pointer = null;
        let suppressClick = false;

        viewport.addEventListener('pointerdown', (event) => {
            if (!event.isPrimary || event.button !== 0) return;
            suppressClick = false;
            pointer = { id: event.pointerId, x: event.clientX, y: event.clientY, dragging: false };
        });

        viewport.addEventListener('pointermove', (event) => {
            if (pointer?.id !== event.pointerId || pointer.dragging) return;
            const horizontal = Math.abs(event.clientX - pointer.x);
            const vertical = Math.abs(event.clientY - pointer.y);
            if (horizontal > 12 && horizontal > vertical) {
                pointer.dragging = true;
                viewport.setPointerCapture(event.pointerId);
            }
        });

        viewport.addEventListener('pointerup', (event) => {
            if (pointer?.id !== event.pointerId) return;
            const horizontal = event.clientX - pointer.x;
            const vertical = event.clientY - pointer.y;
            suppressClick = pointer.dragging;
            pointer = null;
            if (Math.abs(horizontal) >= 42 && Math.abs(horizontal) > Math.abs(vertical)) {
                suppressClick = true;
                updateSlides(horizontal < 0 ? 1 : -1);
            }
        });

        ['pointercancel', 'lostpointercapture', 'pointerleave'].forEach((eventName) => {
            viewport.addEventListener(eventName, (event) => {
                if (pointer?.id === event.pointerId && !viewport.hasPointerCapture(event.pointerId)) {
                    pointer = null;
                }
            });
        });

        viewport.addEventListener('dragstart', (event) => event.preventDefault());
        viewport.addEventListener('click', (event) => {
            if (!suppressClick || event.detail === 0) return;
            suppressClick = false;
            event.preventDefault();
            event.stopPropagation();
        }, true);
    })();
</script>

@endsection
