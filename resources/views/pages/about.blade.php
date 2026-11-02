@extends('layouts.store')

@section('title', 'About Me | Canvas Chronicles')

@section('content')

    <div class="bg-[#F8F4EC]">

        {{-- PERSONAL INTRODUCTION --}}
        <section class="bg-[#EEE5D7] px-5 py-16 sm:py-20 text-center">

            {{-- Round profile picture --}}
            <div class="relative w-36 h-36 sm:w-44 sm:h-44 mx-auto mb-7">

                <div class="absolute -inset-2 rounded-full border border-[#B18A50]"></div>

                <img src="{{ asset('images/artist-photo.jpg') }}" alt="The artist behind Canvas Chronicles"
                    class="w-full h-full rounded-full object-cover border-4 border-[#F8F4EC] shadow-lg">

                <span
                    class="absolute bottom-1 right-1 bg-[#45513D] text-white w-9 h-9 rounded-full flex items-center justify-center text-lg">
                    ✧
                </span>

            </div>

            <p class="text-xs uppercase tracking-[0.3em] text-[#80613B] mb-4">
                The person behind the paintings
            </p>

            <h1 class="font-serif text-4xl sm:text-6xl text-[#292522]">
                Hello, I'm the artist!
            </h1>

            <p class="font-serif italic text-xl sm:text-2xl text-[#45513D] mt-4">
                Welcome to my little creative world ♡
            </p>

            <div class="flex justify-center items-center gap-3 mt-6 text-[#B18A50]">
                <span class="w-12 h-px bg-[#B18A50]"></span>
                ✧
                <span class="w-12 h-px bg-[#B18A50]"></span>
            </div>

        </section>


        {{-- SHORT PERSONAL STORY --}}
        <section class="max-w-3xl mx-auto px-6 py-16 sm:py-20">

            <p class="text-xs uppercase tracking-[0.3em] text-[#B18A50] text-center mb-4">
                A little about me
            </p>

            <h2 class="font-serif text-3xl sm:text-4xl text-center text-[#292522] mb-9">
                How Canvas Chronicles Began
            </h2>

            <div class="space-y-6 text-[#6F685F] text-[15px] sm:text-base leading-8">

                <p>
                    I've always loved painting. It's one of those things that makes
                    me happy and gives me a way to express my creativity. Alongside
                    pursuing my degree in <strong class="text-[#292522] font-medium">Computer Science</strong>,
                    painting has always been a special part of my life.
                </p>

                <p>
                    My journey started with a friend's suggestion to create an
                    Instagram page where I could keep all my artwork together
                    and look back at the paintings I'd made. That's how
                    <a href="https://www.instagram.com/canvas_chronicles_k41/" target="_blank" rel="noopener noreferrer"
                        class="text-[#45513D] underline underline-offset-4 font-medium">
                        Canvas Chronicles
                    </a>
                    began!
                </p>

                <p>
                    At first, it was simply a place to save memories of my art.
                    But eventually, I thought, why not create a website of my own?
                    A place where I could share my paintings and connect with
                    people who appreciate art.
                </p>

                <p>
                    Since I'm studying Computer Science, I thought it would be
                    lovely to bring both my interests together. So I decided to
                    build this website myself, combining what I love with what
                    I'm learning.
                </p>

                <p>
                    And here we are! Something that started as a little Instagram
                    page has become a project I'm truly proud of. I'm excited to
                    share my artwork and this journey with you.
                </p>

            </div>

            {{-- Personal signature --}}
            <div class="text-center mt-12">
                <p class="font-serif italic text-3xl text-[#45513D]">
                    With love and colours,
                </p>

                <p class="text-xs uppercase tracking-[0.25em] text-[#80613B] mt-3">
                    The artist behind Canvas Chronicles
                </p>

                <div class="text-[#B18A50] text-2xl mt-5">♡</div>
            </div>

        </section>


        {{-- MY FIRST THREE PAINTINGS --}}
        <section class="bg-[#EEE5D7] py-16 sm:py-20 px-5">

            <div class="max-w-6xl mx-auto">

                <div class="text-center mb-12">

                    <p class="text-xs uppercase tracking-[0.3em] text-[#B18A50] mb-4">
                        From my early days
                    </p>

                    <h2 class="font-serif text-3xl sm:text-4xl text-[#292522]">
                        A Few of My Early Creations
                    </h2>

                    <p class="text-[#81786D] max-w-xl mx-auto mt-5 leading-7">
                        A little collection of paintings from the early days
                        of my artistic journey. Each one holds a special memory.
                    </p>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-4xl mx-auto">

                    @php
                        $firstPaintings = [
                            [
                                'image' => 'images/first-painting-1.jpg',
                                'title' => 'Early Creation',
                                'number' => '01',
                            ],
                            [
                                'image' => 'images/first-painting-2.jpg',
                                'title' => 'Exploring Colours',
                                'number' => '02',
                            ],
                            [
                                'image' => 'images/first-painting-3.jpg',
                                'title' => 'Growing Through Art',
                                'number' => '03',
                            ],
                        ];
                    @endphp

                    @foreach ($firstPaintings as $painting)
                        <div class="group">

                            <div class="bg-[#F8F4EC] p-2 shadow-md
                        overflow-hidden">

                                <div class="h-64 sm:h-56 flex items-center justify-center">

                                    <img src="{{ asset($painting['image']) }}" alt="{{ $painting['title'] }}"
                                        class="max-w-full max-h-full w-auto h-auto object-contain
                               transition duration-500
                               group-hover:scale-[1.03]">

                                </div>

                            </div>

                            <div class="text-center mt-4">

                                <p class="text-xs tracking-[0.2em] text-[#B18A50]">
                                    {{ $painting['number'] }}
                                </p>

                                <h3 class="font-serif text-lg text-[#292522] mt-2">
                                    {{ $painting['title'] }}
                                </h3>

                            </div>

                        </div>
                    @endforeach

                </div>
                <p class="font-serif italic text-xl text-[#45513D] text-center mt-12">
                    Little beginnings, beautiful memories. ♡
                </p>

            </div>

        </section>
        {{-- ART AND TECHNOLOGY --}}
        <section class="bg-[#45513D] py-14 sm:py-16 px-5">
            <div class="max-w-4xl mx-auto text-center">

                <p class="text-xs uppercase tracking-[0.3em] text-[#E9DFC9] mb-4">
                    Two things I love
                </p>

                <h2 class="font-serif text-3xl sm:text-4xl text-[#F8F4EC]">
                    Art & Technology
                </h2>

                <p class="text-[#E9DFC9] leading-8 max-w-2xl mx-auto mt-5">
                    One lets me express my creativity through colours, while the
                    other lets me turn ideas into reality. Canvas Chronicles is
                    where these two worlds meet.
                </p>

                <div class="flex justify-center gap-12 mt-8">
                    <div>
                        <span class="text-3xl text-[#D5B77F]">✿</span>
                        <p class="text-sm text-[#F8F4EC] mt-2">Painting</p>
                    </div>

                    <div>
                        <span class="text-3xl text-[#D5B77F]">⌘</span>
                        <p class="text-sm text-[#F8F4EC] mt-2">Technology</p>
                    </div>
                </div>

            </div>
        </section>


        {{-- INSTAGRAM --}}
        <section class="py-16 px-5 text-center">

            <p class="text-xs uppercase tracking-[0.3em] text-[#B18A50] mb-4">
                Let's stay connected
            </p>

            <h2 class="font-serif text-3xl sm:text-4xl text-[#292522]">
                Come say hello!
            </h2>

            <p class="text-[#81786D] mt-4 max-w-lg mx-auto leading-7">
                I'd love for you to follow along, explore my artwork,
                and become a little part of this journey.
            </p>

            <a href="https://www.instagram.com/canvas_chronicles_k41/" target="_blank" rel="noopener noreferrer"
                class="inline-flex mt-7 bg-[#45513D] hover:bg-[#35402F] text-white px-8 py-4 rounded-full text-sm tracking-wider transition">
                Follow me on Instagram ↗
            </a>

        </section>

    </div>

@endsection
