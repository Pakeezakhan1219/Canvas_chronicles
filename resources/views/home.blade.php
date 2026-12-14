@extends('layouts.store')

@section('title', 'Canvas Chronicles | Art That Tells a Story')
@section('meta_description', 'Explore paintings and calligraphy from Canvas Chronicles. Browse featured artwork, collections, and the latest pieces from the studio.')

@push('styles')
    <style>
        .canvas-home {
            --paper: #faf9f6;
            --surface: #fffefa;
            --wall: #eeeae1;
            --ink: #262722;
            --muted: #5e5f55;
            --accent: #615944;
            --line: #dcd8cf;
            --display: Georgia, 'Times New Roman', serif;
            background: var(--paper);
            color: var(--ink);
            font-family: system-ui, sans-serif;
        }

        .canvas-home [hidden] { display: none !important; }

        .canvas-home :focus-visible {
            outline: 2px solid currentColor;
            outline-offset: 3px;
        }

        .canvas-home__wrap {
            width: min(calc(100% - clamp(2rem, 8vw, 8rem)), 74rem);
            margin-inline: auto;
        }

        .canvas-home__section { padding-block: clamp(3.3rem, 7vw, 6rem); }

        .canvas-home__hero {
            background: #f4f1ea;
            border-bottom: 1px solid var(--line);
        }

        .canvas-home__hero-grid {
            display: grid;
            grid-template-columns: minmax(0, .94fr) minmax(0, 1.06fr);
            align-items: center;
            gap: clamp(1.5rem, 5vw, 5.25rem);
            padding-block: clamp(2.2rem, 6vw, 5.5rem);
        }

        .canvas-home__intro { min-width: 0; }

        .canvas-home__eyebrow,
        .canvas-home__category {
            color: var(--accent);
            font-size: .68rem;
            font-weight: 650;
            letter-spacing: .13em;
            line-height: 1.5;
            text-transform: uppercase;
        }

        .canvas-home__title,
        .canvas-home__heading,
        .canvas-home__card-title {
            margin: 0;
            font-family: var(--display);
            font-weight: 400;
        }

        .canvas-home__title {
            margin-block: .9rem 1rem;
            font-size: clamp(3.05rem, 6.1vw, 5.6rem);
            line-height: .99;
            letter-spacing: -.065em;
        }

        .canvas-home__title span {
            display: block;
            color: var(--accent);
            font-style: italic;
            font-weight: 400;
        }

        .canvas-home__intro p:not(.canvas-home__eyebrow) {
            max-width: 37ch;
            color: var(--muted);
            font-size: clamp(.95rem, 1.15vw, 1.05rem);
            line-height: 1.7;
        }

        .canvas-home__hero-media {
            display: grid;
            place-items: center;
            margin: 0;
            padding: clamp(1.6rem, 4vw, 3.5rem);
            background: linear-gradient(140deg, #e9e4d9, #d7cebd);
            perspective: 70rem;
        }

        .canvas-home__frame {
            position: relative;
            display: block;
            width: min(100%, 27rem);
            aspect-ratio: 1.12;
            padding: clamp(.38rem, .8vw, .66rem);
            background: #f4e8d1;
            border: 1px solid #ad9b7b;
            transform: rotateY(-8deg) rotateX(3deg) rotateZ(-2deg);
            box-shadow: 7px 8px 0 #89785e, 16px 23px 28px #4a382d44;
        }

        .canvas-home__frame img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 43%;
            background: #d8c6a7;
        }

        .canvas-home__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .5rem 1.3rem;
            margin-top: 1.5rem;
        }

        .canvas-home__button,
        .canvas-home__link {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            width: fit-content;
            min-height: 2.75rem;
            color: inherit;
            font-size: .84rem;
            font-weight: 650;
        }

        .canvas-home__button {
            min-height: 3rem;
            padding: .68rem 1.1rem;
            background: var(--ink);
            color: var(--surface);
            text-decoration: none;
        }

        .canvas-home__button:hover { background: #46483d; }

        .canvas-home__link {
            text-decoration: underline;
            text-underline-offset: .28em;
        }

        .canvas-home__link:hover { text-decoration-thickness: 2px; }

        .canvas-home__section-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: baseline;
            gap: .45rem 1rem;
            margin-bottom: 1.3rem;
            padding-bottom: .55rem;
            border-bottom: 1px solid var(--line);
        }

        .canvas-home__heading {
            font-size: clamp(2.25rem, 4.4vw, 3.85rem);
            line-height: 1.03;
            letter-spacing: -.048em;
        }

        .canvas-home__art-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: clamp(.85rem, 2.2vw, 1.6rem);
            row-gap: 1.65rem;
        }

        .canvas-home__art-link,
        .canvas-home__collection {
            display: block;
            height: 100%;
            color: inherit;
            text-decoration: none;
        }

        .canvas-home__media {
            position: relative;
            display: grid;
            place-items: center;
            aspect-ratio: 1;
            overflow: hidden;
            background: var(--wall);
            border: 1px solid var(--line);
        }

        .canvas-home__art-link .canvas-home__media {
            aspect-ratio: 4 / 4.3;
            box-shadow: 0 2px 0 #2627220a;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .canvas-home__media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            .canvas-home__art-link:hover .canvas-home__media {
                transform: translateY(-3px);
                box-shadow: 0 5px 0 #2627220d, 0 9px 14px #26272212;
            }
        }

        .canvas-home__fallback {
            padding: .55rem;
            color: var(--muted);
            text-align: center;
            font-size: .75rem;
        }

        .canvas-home__badge {
            position: absolute;
            top: .5rem;
            left: .5rem;
            padding: .3rem .45rem;
            background: var(--surface);
            color: var(--ink);
            font-size: .65rem;
            font-weight: 650;
        }

        .canvas-home__card-info {
            display: grid;
            align-content: start;
            gap: .3rem;
            padding-top: .8rem;
            overflow-wrap: anywhere;
        }

        .canvas-home__card-title {
            font-size: clamp(1rem, 1.85vw, 1.55rem);
            line-height: 1.16;
            letter-spacing: -.025em;
        }

        .canvas-home__art-link:hover .canvas-home__card-title,
        .canvas-home__collection:hover .canvas-home__card-title {
            text-decoration: underline;
            text-underline-offset: .2em;
        }

        .canvas-home__price {
            display: flex;
            flex-wrap: wrap;
            gap: .2rem .6rem;
            font-size: .82rem;
            font-weight: 650;
        }

        .canvas-home__price s { color: var(--muted); font-weight: 400; }

        .canvas-home__collections {
            background: #f3f0e9;
            border-block: 1px solid var(--line);
        }

        .canvas-home__controls { display: flex; gap: .5rem; }

        .canvas-home__control {
            display: grid;
            place-items: center;
            width: 2.75rem;
            height: 2.75rem;
            border: 1px solid var(--line);
            background: var(--paper);
            color: var(--ink);
            cursor: pointer;
        }

        .canvas-home__control:enabled:hover { border-color: var(--ink); }
        .canvas-home__control:disabled { opacity: .4; cursor: default; }

        .canvas-home__track {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: calc((100% - 4rem) / 5);
            gap: 1rem;
            overflow-x: auto;
            overscroll-behavior-inline: contain;
            scroll-padding-inline: .4rem;
            scroll-snap-type: x mandatory;
            scrollbar-color: #8e8474 transparent;
            scrollbar-width: thin;
            margin: 0;
            padding: .4rem .4rem .75rem;
            list-style: none;
        }

        .canvas-home__track li { min-width: 0; scroll-snap-align: start; }

        .canvas-home__collection-caption {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: .4rem;
            padding-top: .55rem;
            overflow-wrap: anywhere;
        }

        .canvas-home__initial {
            color: var(--accent);
            font-family: var(--display);
            font-size: 2.6rem;
        }

        .canvas-home__story {
            display: grid;
            grid-template-columns: minmax(0, .65fr) minmax(0, 1.35fr);
            border-block: 1px solid var(--line);
            scroll-margin-top: 7rem;
        }

        .canvas-home__story-media {
            display: grid;
            place-items: center;
            padding: 1.6rem;
            background: var(--wall);
        }

        .canvas-home__story-media img {
            width: min(100%, 9rem);
            aspect-ratio: 1;
            object-fit: cover;
            border-radius: 50%;
        }

        .canvas-home__story-copy {
            display: grid;
            align-content: center;
            gap: .85rem;
            padding: clamp(1.4rem, 4vw, 3.3rem);
        }

        .canvas-home__story-copy p { max-width: 48ch; color: var(--muted); line-height: 1.65; }
        .canvas-home__faq { scroll-margin-top: 6rem; }

        .canvas-home__faq-grid {
            display: grid;
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.65fr);
            gap: clamp(1.25rem, 5vw, 4rem);
        }

        .canvas-home__faq-item { border-bottom: 1px solid var(--line); }
        .canvas-home__faq-item:first-child { border-top: 1px solid var(--line); }

        .canvas-home__faq-item summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .85rem;
            min-height: 3.5rem;
            padding: .75rem .25rem;
            list-style: none;
            cursor: pointer;
            font-size: .94rem;
            font-weight: 650;
        }

        .canvas-home__faq-item summary::-webkit-details-marker { display: none; }
        .canvas-home__faq-item summary:hover { color: var(--accent); }
        .canvas-home__faq-icon { flex: none; font-size: 1.2rem; }
        .canvas-home__faq-item[open] .canvas-home__faq-icon { transform: rotate(45deg); }

        .canvas-home__faq-answer {
            max-width: 65ch;
            padding: 0 .25rem .9rem;
            color: var(--muted);
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .canvas-home__empty {
            padding: 1rem 0;
            color: var(--muted);
        }

        .canvas-home__social {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .3rem 1rem;
            padding-block: .9rem;
            border-block: 1px solid var(--line);
        }

        .canvas-home__social .canvas-home__heading { font-size: clamp(1.65rem, 3vw, 2.55rem); }

        @media (max-width: 940px) {
            .canvas-home__track { grid-auto-columns: calc((100% - 3rem) / 4); }
        }

        @media (max-width: 700px) {
            .canvas-home__hero-grid,
            .canvas-home__faq-grid { grid-template-columns: minmax(0, 1fr); }

            .canvas-home__hero-grid { gap: 1.4rem; }
            .canvas-home__hero-media { padding: 1.4rem 1.7rem; }

            .canvas-home__frame {
                transform: rotateZ(-1.5deg);
                box-shadow: 4px 5px 0 #89785e, 8px 10px 14px #4a382d33;
            }

            .canvas-home__art-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .canvas-home__track { grid-auto-columns: 43%; }
            .canvas-home__story { grid-template-columns: minmax(0, 1fr); }
            .canvas-home__story-media img { width: 6.5rem; }
        }
    </style>
@endpush

@section('content')
    <div class="canvas-home">
        <section class="canvas-home__hero" aria-labelledby="canvas-home-title">
            <div class="canvas-home__wrap canvas-home__hero-grid">
                <div class="canvas-home__intro">
                    <p class="canvas-home__eyebrow">Paintings &amp; calligraphy</p>
                    <h1 id="canvas-home-title" class="canvas-home__title">
                        Art for spaces <span>with soul.</span>
                    </h1>
                    <p>Discover paintings and calligraphy for the spaces you call home.</p>
                    <div class="canvas-home__actions">
                        <a href="{{ route('paintings.index') }}" class="canvas-home__button">
                            Explore artwork <span aria-hidden="true">↗</span>
                        </a>
                        <a href="#about" class="canvas-home__link">Our story</a>
                    </div>
                </div>

                <figure class="canvas-home__hero-media">
                    <picture class="canvas-home__frame">
                        @if (is_file(public_path('images/canvas-hero-640.webp')) && is_file(public_path('images/canvas-hero-1120.webp')))
                            <source type="image/webp"
                                srcset="{{ asset('images/canvas-hero-640.webp') }} 640w,
                                    {{ asset('images/canvas-hero-1120.webp') }} 1117w"
                                sizes="(max-width: 700px) calc(100vw - 6rem), 27rem">
                        @endif
                        <img src="{{ asset('images/hero-artwork.png') }}" width="1117" height="1280"
                            alt="Framed mountain landscape in warm earth tones, displayed on a softly lit wall"
                            fetchpriority="high">
                    </picture>
                </figure>
            </div>
        </section>

        <section class="canvas-home__section canvas-home__wrap" aria-labelledby="canvas-featured-title">
            <div class="canvas-home__section-head">
                <h2 id="canvas-featured-title" class="canvas-home__heading">Featured artwork</h2>
                <a href="{{ route('paintings.index') }}" class="canvas-home__link">
                    View all artwork <span aria-hidden="true">↗</span>
                </a>
            </div>

            @if ($featuredPaintings->isNotEmpty())
                <div class="canvas-home__art-grid">
                    @foreach ($featuredPaintings as $painting)
                        <article aria-labelledby="canvas-featured-{{ $loop->index }}">
                            <a href="{{ route('paintings.show', $painting) }}" class="canvas-home__art-link"
                                aria-labelledby="canvas-featured-{{ $loop->index }}">
                                <div class="canvas-home__media">
                                    @if ($painting->primaryImage)
                                        <img src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                            alt="{{ $painting->primaryImage->alt_text ?: $painting->title }}"
                                            loading="lazy" decoding="async">
                                @else
                                    <span class="canvas-home__fallback">Image unavailable</span>
                                @endif
                                @if ($painting->discount_price)
                                    <span class="canvas-home__badge">Special price</span>
                                @endif
                            </div>

                            <div class="canvas-home__card-info">
                                <p class="canvas-home__category">{{ $painting->category->name ?? 'Artwork' }}</p>
                                <h3 id="canvas-featured-{{ $loop->index }}" class="canvas-home__card-title">
                                    {{ $painting->title }}
                                </h3>
                                <p class="canvas-home__price">
                                    @if ($painting->discount_price)
                                        <span>Rs. {{ number_format($painting->discount_price) }}</span>
                                        <s aria-label="Original price Rs. {{ number_format($painting->price) }}">
                                            Rs. {{ number_format($painting->price) }}
                                        </s>
                                    @else
                                        <span>Rs. {{ number_format($painting->price) }}</span>
                                    @endif
                                </p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            @else
                <p class="canvas-home__empty">Featured artwork will appear here soon.</p>
            @endif
        </section>

        <section class="canvas-home__section canvas-home__collections" aria-labelledby="canvas-collections-title">
            <div class="canvas-home__wrap">
                <div class="canvas-home__section-head">
                    <h2 id="canvas-collections-title" class="canvas-home__heading">Explore collections</h2>
                    @if ($categories->isNotEmpty())
                        <div id="canvas-collection-controls" class="canvas-home__controls" hidden>
                            <button type="button" class="canvas-home__control" data-direction="-1"
                                aria-controls="canvas-collections-track" aria-label="Previous collections">
                                <span aria-hidden="true">←</span>
                            </button>
                            <button type="button" class="canvas-home__control" data-direction="1"
                                aria-controls="canvas-collections-track" aria-label="Next collections">
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    @endif
                </div>

                @if ($categories->isNotEmpty())
                    <ul id="canvas-collections-track" class="canvas-home__track">
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('paintings.index', ['category' => $category->slug]) }}"
                                    class="canvas-home__collection">
                                    <div class="canvas-home__media">
                                        @if ($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" alt=""
                                                loading="lazy" decoding="async">
                                        @else
                                            <span class="canvas-home__initial" aria-hidden="true">
                                                {{ mb_strtoupper(mb_substr($category->name, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="canvas-home__collection-caption">
                                        <h3 class="canvas-home__card-title">{{ $category->name }}</h3>
                                        <span aria-hidden="true">↗</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="canvas-home__empty">Collections will be available soon.</p>
                @endif
            </div>
        </section>

        <section class="canvas-home__section canvas-home__wrap" aria-labelledby="canvas-latest-title">
            <div class="canvas-home__section-head">
                <h2 id="canvas-latest-title" class="canvas-home__heading">Latest from the studio</h2>
                <a href="{{ route('paintings.index') }}" class="canvas-home__link">
                    Browse the gallery <span aria-hidden="true">↗</span>
                </a>
            </div>

            @if ($latestPaintings->isNotEmpty())
                <div class="canvas-home__art-grid">
                    @foreach ($latestPaintings->take(4) as $painting)
                        <article>
                            <a href="{{ route('paintings.show', $painting) }}" class="canvas-home__art-link"
                                aria-labelledby="canvas-latest-{{ $loop->index }}">
                                <div class="canvas-home__media">
                                    @if ($painting->primaryImage)
                                        <img src="{{ asset('storage/' . $painting->primaryImage->image_path) }}"
                                            alt="{{ $painting->primaryImage->alt_text ?: $painting->title }}"
                                            loading="lazy" decoding="async">
                                    @else
                                        <span class="canvas-home__fallback">Image unavailable</span>
                                    @endif
                                </div>

                                <div class="canvas-home__card-info">
                                    <p class="canvas-home__category">{{ $painting->category->name ?? 'Artwork' }}</p>
                                    <h3 id="canvas-latest-{{ $loop->index }}" class="canvas-home__card-title">
                                        {{ $painting->title }}
                                    </h3>
                                    <p class="canvas-home__price">
                                        Rs. {{ number_format($painting->discount_price ?? $painting->price) }}
                                    </p>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="canvas-home__empty">New artwork will appear here soon.</p>
            @endif
        </section>

        <section id="about" class="canvas-home__wrap canvas-home__story" aria-labelledby="canvas-story-title">
            <div class="canvas-home__story-media">
                <img src="{{ asset('images/logo.png') }}" alt="" loading="lazy" decoding="async">
            </div>
            <div class="canvas-home__story-copy">
                <h2 id="canvas-story-title" class="canvas-home__heading">Our story</h2>
                <p>
                    Canvas Chronicles brings together paintings and calligraphy shaped by faith,
                    creativity, and feeling. We make pieces for the spaces you live in and the
                    things you want to keep close.
                </p>
                <a href="{{ route('paintings.index') }}" class="canvas-home__link">
                    Discover the collection <span aria-hidden="true">↗</span>
                </a>
            </div>
        </section>

        <section id="faq" class="canvas-home__section canvas-home__wrap canvas-home__faq"
            aria-labelledby="canvas-faq-title">
            <div class="canvas-home__faq-grid">
                <h2 id="canvas-faq-title" class="canvas-home__heading">Questions &amp; answers</h2>

                @if ($faqs->isNotEmpty())
                    <div>
                        @foreach ($faqs as $faq)
                            <details class="canvas-home__faq-item">
                                <summary>
                                    <span>{{ $faq->question }}</span>
                                    <span class="canvas-home__faq-icon" aria-hidden="true">+</span>
                                </summary>
                                <p class="canvas-home__faq-answer">{{ $faq->answer }}</p>
                            </details>
                        @endforeach
                    </div>
                @else
                    <div class="canvas-home__empty">
                        <p>Have a question about artwork, ordering, or delivery?</p>
                        <a href="{{ route('chat.index') }}" class="canvas-home__link">
                            Chat with us <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="canvas-home__wrap canvas-home__social" aria-labelledby="canvas-instagram-title">
            <h2 id="canvas-instagram-title" class="canvas-home__heading">From the studio</h2>
            <a href="https://www.instagram.com/canvas_chronicles_k41/" target="_blank" rel="noopener noreferrer"
                class="canvas-home__link">
                @@canvas_chronicles_k41 <span aria-hidden="true">↗</span>
            </a>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const track = document.getElementById('canvas-collections-track');
            const controls = document.getElementById('canvas-collection-controls');

            if (!track || !controls) return;

            const previous = controls.querySelector('[data-direction="-1"]');
            const next = controls.querySelector('[data-direction="1"]');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

            const updateControls = () => {
                const end = track.scrollWidth - track.clientWidth;
                controls.hidden = end <= 4;
                previous.disabled = track.scrollLeft <= 4;
                next.disabled = track.scrollLeft >= end - 4;
            };

            controls.addEventListener('click', (event) => {
                const button = event.target.closest('button[data-direction]');

                if (!button) return;

                const cards = track.children;
                const step = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth;
                const visibleCards = Math.max(1, Math.floor((track.clientWidth + 2) / step));

                track.scrollBy({
                    left: Number(button.dataset.direction) * visibleCards * step,
                    behavior: reducedMotion.matches ? 'instant' : 'smooth',
                });
            });

            track.addEventListener('scroll', updateControls, { passive: true });
            window.addEventListener('resize', updateControls);
            updateControls();
        })();
    </script>
@endpush

