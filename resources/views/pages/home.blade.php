@extends('layouts.app')

@section('title', 'Beranda')

@php
    // Data contoh untuk tampilan homepage.
    $services = [
        [
            'title' => 'Distribusi Kargo Darat',
            'icon' => 'heroicon-o-truck',
            'description' => 'Pengiriman dari pelabuhan menuju tujuan akhir dengan koordinasi yang terintegrasi.',
        ],
        [
            'title' => 'Cargo Handling',
            'icon' => 'heroicon-o-cube',
            'description' => 'Penanganan berbagai jenis kargo dengan fokus pada keamanan dan kelancaran operasional.',
        ],
        [
            'title' => 'Receiving & Delivery',
            'icon' => 'heroicon-o-archive-box-arrow-down',
            'description' => 'Penerimaan dan penyerahan kargo untuk mendukung kelancaran arus barang.',
        ],
        [
            'title' => 'Stevedoring',
            'icon' => 'heroicon-o-arrows-up-down',
            'description' => 'Layanan bongkar muat kapal dengan mengutamakan efisiensi, keselamatan, dan standar K3.',
        ],
    ];

    $benefits = [
        [
            'title' => 'Fast & Secure Delivery',
            'icon' => 'heroicon-o-shield-check',
            'description' => 'Koordinasi pengiriman dengan perhatian pada keamanan kargo sepanjang perjalanan.',
        ],
        [
            'title' => 'Custom Shipping Plans',
            'icon' => 'heroicon-o-clipboard-document-list',
            'description' => 'Perencanaan logistik sesuai jenis muatan dan kebutuhan bisnis Anda.',
        ],
        [
            'title' => 'Operational Support',
            'icon' => 'heroicon-o-phone-arrow-up-right',
            'description' => 'Komunikasi yang terhubung untuk mendukung kelancaran kegiatan logistik.',
        ],
    ];

    $stripServices = [
        'Global Logistics' => null,
        'Land Transport' => null,
        'Cargo Handling' => null,
        'Container Shipping' => null,
        'Port Services' => null,
        'Sea Freight' => null,
    ];

    $partnerRows = [
        [
            'Arunika Maritime' => ['heroicon-s-globe-alt', 'text-[#075056]'],
            'Lintas Kargo' => ['heroicon-s-arrows-right-left', 'text-[#B24713] uppercase tracking-tight'],
            'Jala Terminal' => ['heroicon-s-squares-2x2', 'text-[#245097]'],
            'Teras Freight' => ['heroicon-o-truck', 'text-[#452587] italic'],
            'Nusa Portworks' => ['heroicon-s-building-office-2', 'text-[#154337] uppercase tracking-tight'],
            'Raya Supply' => ['heroicon-o-rectangle-stack', 'text-[#34476D]'],
        ],
        [
            'Benua Express' => ['heroicon-s-paper-airplane', 'text-[#204977] italic'],
            'Samudra Link' => ['heroicon-s-signal', 'text-[#146C62]'],
            'Orbit Kargo' => ['heroicon-o-cube', 'text-[#2C2F64] uppercase tracking-tight'],
            'Delta Terminal' => ['heroicon-s-swatch', 'text-[#98512D]'],
            'Laju Logistik' => ['heroicon-s-bolt', 'text-[#664198] italic'],
            'Cakra Shipping' => ['heroicon-o-globe-alt', 'text-[#075056] uppercase tracking-tight'],
        ],
    ];

    $aboutTags = [
        ['Trusted Logistics Partner', 'Built on trust. Driven by care.', 'check-badge', 'bottom-24 right-4 sm:right-12'],
        ['Seamless Shipping', 'Moving cargo with confidence.', 'arrows-right-left', 'bottom-3 right-8 sm:right-24'],
    ];
@endphp

@section('content')
    <div class="text-[#16232A]">

        {{-- HERO --}}
        <section
            id="home"
            class="relative isolate flex min-h-170 scroll-mt-28 items-center overflow-hidden bg-[#075056] text-white lg:min-h-195"
        >
            <img
                src="{{ asset('images/Hero-home.jpg') }}"
                alt="Hero-Home"
                fetchpriority="high"
                class="absolute inset-0 -z-20 h-full w-full object-cover"
            >

            <div class="pointer-events-none absolute inset-0 -z-10 bg-linear-to-r from-[#16232A]/95 via-[#075056]/60 to-[#075056]/20"></div>

            <div class="mx-auto w-full max-w-7xl px-5 pb-20 pt-40 md:px-10">
                <p class="mb-7 text-xs tracking-[0.18em]" data-reveal="hero">
                    <span class="mr-2 inline-block size-2 rounded-full bg-[#FF5B04]"></span>
                    PT. PHALAMAS WIRAMUSTI
                </p>

                <h1 class="max-w-4xl text-5xl font-semibold leading-[1.05] tracking-[-0.04em] max-[359px]:text-[2.65rem] sm:text-7xl lg:text-8xl" data-reveal="hero" data-reveal-delay="80">
                    Moving cargo.<br>

                    <span class="font-normal text-[#E4EEF0]">
                        Connecting
                    </span><br>

                    possibilities.
                </h1>

                <div class="mt-10 flex flex-wrap items-center gap-8" data-reveal="hero" data-reveal-delay="170">
                    <p class="max-w-sm text-sm leading-7 text-white/80">
                        Your trusted partner in maritime logistics.<br>
                        Solusi menyeluruh untuk perjalanan kargo Anda.
                    </p>

                    <a
                        href="#services"
                        class="inline-flex min-h-12 items-center justify-center gap-5 rounded-xl bg-[#E4EEF0] px-6 py-3 text-sm font-semibold text-[#075056] transition hover:bg-white motion-safe:hover:-translate-y-0.5"
                    >
                        Explore our services

                        <svg
                            class="size-5 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            aria-hidden="true"
                        >
                            <path d="M6 18 18 6M6 6h12v12"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        {{-- STRIP LAYANAN --}}
        <x-loop-strip :items="$stripServices" label="Ringkasan layanan" class="bg-[#FF5B04] text-[#16232A]" />

        {{-- ABOUT US --}}
        <section id="about" class="scroll-mt-28 bg-white py-20 lg:py-28">
            <div class="mx-auto grid w-full max-w-7xl items-center gap-14 px-5 md:px-10 lg:grid-cols-2 lg:gap-24">

                <div class="relative mx-auto w-full max-w-lg pb-8 pl-6 pt-8 sm:pl-10" data-reveal="image">
                    <div class="absolute inset-y-0 left-0 right-16 rounded-2xl bg-[#E4EEF0]"></div>

                    <img
                        src="{{ asset('images/port-operations.webp') }}"
                        alt="Aktivitas logistik di pelabuhan, foto ilustrasi"
                        loading="lazy"
                        class="relative h-110 w-full rounded-2xl object-cover sm:h-130"
                    >

                    @foreach ($aboutTags as [$title, $caption, $icon, $position])
                        <div class="absolute {{ $position }} flex items-center gap-3 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-lg">
                            <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-[#E4EEF0] text-[#075056]">
                                @svg('heroicon-o-' . $icon, 'size-5', ['aria-hidden' => 'true'])
                            </span>

                            <div>
                                <p class="text-xs font-bold text-[#075056]">{{ $title }}</p>
                                <p class="mt-1 text-[10px] text-slate-500">{{ $caption }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div data-reveal="right">
                    <span class="mb-5 inline-block rounded-full border border-[#075056]/40 px-3 py-1 text-[11px] uppercase tracking-wider text-[#075056]">
                        About us
                    </span>

                    <h2 class="text-4xl leading-tight tracking-tight md:text-5xl">
                        <strong>At Phalamas,</strong>
                        we are a trusted logistics partner providing
                        end-to-end freight solutions.
                    </h2>

                    <p class="mt-7 text-sm leading-relaxed text-slate-600">
                        PT Phalamas Wiramusti menyediakan jasa bongkar muat
                        kapal dan logistik maritim terintegrasi di Probolinggo,
                        Gresik, dan Surabaya. Kami mengutamakan efisiensi,
                        keamanan, dan standar K3 dalam setiap perjalanan kargo.
                    </p>

                    <a
                        href="#contact"
                        class="mt-7 inline-flex min-h-12 items-center justify-center gap-3 rounded-lg bg-[#075056] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#16232A] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#075056] motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none lg:mt-12 lg:gap-5 lg:px-8 lg:py-4"
                    >
                        More About Us

                        <svg
                            class="size-5 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            aria-hidden="true"
                        >
                            <path d="M6 18 18 6M6 6h12v12"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        {{-- INFORMASI SINGKAT --}}
        <div class="bg-[#075056] py-8 text-white lg:py-11">
            <dl class="mx-auto grid w-full max-w-7xl grid-cols-3 gap-3 px-4 md:gap-6 md:px-10">
                @foreach ([
                    ['24/7', 'Operational support'],
                    ['03', 'Locations in East Java'],
                    ['K3', 'Safety in every operation'],
                ] as [$number, $caption])
                    <div class="flex flex-col items-center justify-center gap-2 text-center md:flex-row md:gap-4 md:text-left lg:gap-6">
                        <dt class="max-w-36 text-xs leading-tight text-white/85 md:order-2 md:text-sm lg:text-base">
                            {{ $caption }}
                        </dt>

                        <dd class="order-first text-3xl font-semibold tracking-tight md:text-5xl lg:text-6xl">
                            {{ $number }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- PARTNERSHIP --}}
        <section
            id="partnership"
            class="scroll-mt-28 bg-white pb-14 pt-16 lg:pb-20 lg:pt-28"
            aria-labelledby="partnership-title"
        >
            <header class="mx-auto grid w-full max-w-7xl items-center gap-5 px-5 md:grid-cols-[1fr_1.15fr] md:px-10" data-reveal>
                <h2 id="partnership-title" class="text-4xl leading-tight tracking-tight md:text-5xl lg:text-6xl">
                    Our <strong>Partnership</strong>
                </h2>

                <p class="max-w-2xl text-base leading-snug text-slate-600 md:justify-self-end md:text-right lg:text-2xl">
                    Kami membangun kolaborasi dengan pelaku pelayaran dan logistik
                    untuk memperlancar perjalanan kargo dari pelabuhan ke tujuan akhir.
                </p>
            </header>

            <div class="mt-16 space-y-4 md:mt-24 md:space-y-7 lg:mt-44" data-reveal="image">
                @foreach ($partnerRows as $partners)
                    <x-loop-strip
                        :items="$partners"
                        label="Contoh logo mitra, baris {{ $loop->iteration }}"
                        :partners="true"
                        :class="$loop->even ? 'loop-strip--reverse' : ''"
                    />
                @endforeach
            </div>

            <p class="mx-auto mt-6 max-w-7xl px-5 text-xs text-slate-500 md:px-10">
                Nama dan logo mitra di atas adalah ilustrasi.
            </p>
        </section>

        {{-- SERVICES --}}
        <section
            id="services"
            class="scroll-mt-28 bg-[#E4EEF0] py-20 lg:py-28"
        >
            <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 md:px-10 lg:grid-cols-[0.9fr_1.4fr] lg:gap-20">
                <div data-reveal="left">
                    <span class="mb-5 inline-block rounded-full border border-[#075056]/40 px-3 py-1 text-[11px] uppercase tracking-wider text-[#075056]">
                        What we do
                    </span>

                    <h2 class="text-4xl leading-tight tracking-tight md:text-5xl">
                        <strong>Our Logistics</strong><br>
                        Services
                    </h2>

                    <p class="mt-6 max-w-sm text-sm leading-relaxed text-slate-600">
                        End-to-end logistics solutions built to support
                        businesses of every size.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($services as $service)
                        <a
                            href="#contact"
                            data-reveal="card"
                            data-reveal-delay="{{ ($loop->index % 2) * 85 }}"
                            class="rounded-2xl p-6 transition duration-200 hover:shadow-xl hover:shadow-[#075056]/10 motion-safe:hover:-translate-y-1 motion-reduce:transition-none {{ in_array($loop->index, [1, 2]) ? 'bg-[#075056] text-white' : 'bg-white text-[#16232A]' }}"
                        >
                            <span class="inline-grid size-10 place-items-center rounded-xl bg-current/10">
                                @svg($service['icon'], 'size-6', ['aria-hidden' => 'true'])
                            </span>

                            <h3 class="mb-3 mt-9 text-lg font-semibold tracking-tight">
                                {{ $service['title'] }}
                            </h3>

                            <p class="text-xs leading-6 opacity-75">
                                {{ $service['description'] }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- WHY CHOOSE US --}}
        <section
            id="why-us"
            class="relative isolate scroll-mt-28 overflow-hidden bg-[#16232A] pb-6 pt-16 text-white lg:pb-8 lg:pt-24"
        >
            <img
                src="{{ asset('images/Why Choose Us.jpg') }}"
                alt="Why Choose Us"
                loading="lazy"
                class="absolute inset-0 -z-20 h-full w-full object-cover"
            >

            <div class="pointer-events-none absolute inset-0 -z-10 bg-linear-to-b from-[#16232A]/95 via-[#16232A]/50 to-[#16232A]/80"></div>

            <div class="mx-auto flex min-h-132 w-full max-w-7xl flex-col px-5 md:px-10">
                <div class="flex flex-col items-start justify-between gap-7 lg:flex-row" data-reveal>
                    <h2 class="max-w-3xl text-4xl leading-tight tracking-tight md:text-5xl">
                        <strong>Why businesses choose us</strong>
                        for their logistics and shipping?
                    </h2>

                    <a
                        href="#contact"
                        class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-full border border-white/50 px-6 py-3 text-sm font-semibold transition hover:bg-white/10"
                    >
                        Learn more
                    </a>
                </div>

                <div class="mt-auto grid gap-4 pt-20 md:grid-cols-3">
                    @foreach ($benefits as $benefit)
                        <article
                            class="rounded-2xl border border-white/30 bg-[#16232A]/85 p-6 backdrop-blur-md transition-colors hover:border-white/55 hover:bg-[#075056]"
                            data-reveal="card"
                            data-reveal-delay="{{ $loop->index * 75 }}"
                        >
                            <span class="mb-5 grid size-11 place-items-center rounded-xl bg-[#E4EEF0] text-[#075056]">
                                @svg($benefit['icon'], 'size-6', ['aria-hidden' => 'true'])
                            </span>

                            <h3 class="mb-3 text-lg font-semibold">
                                {{ $benefit['title'] }}
                            </h3>

                            <p class="text-xs leading-6 text-white/80">
                                {{ $benefit['description'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- LOCATIONS --}}
        <section
            id="locations"
            class="scroll-mt-28 bg-slate-50 py-20 lg:py-28"
        >
            <div class="mx-auto w-full max-w-7xl px-5 md:px-10">
                <div class="flex flex-col justify-between gap-6 md:flex-row" data-reveal>
                    <h2 class="text-4xl leading-tight tracking-tight md:text-5xl">
                        Our <strong>Locations</strong>
                    </h2>

                    <p class="max-w-md text-sm leading-relaxed text-slate-600">
                        Closer to your business.<br>
                        Jangkauan layanan di Probolinggo, Gresik, dan Surabaya.
                    </p>
                </div>

                <figure class="my-9 lg:my-12" data-reveal="image">
                    <img
                        src="{{ asset('images/map-indonesia.webp') }}"
                        width="1520"
                        height="577"
                        loading="lazy"
                        alt="Peta Indonesia dengan batas provinsi dan sorotan hijau pada Jawa Timur"
                        class="h-auto w-full"
                    >

                    <figcaption class="mt-3 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-[#075056]" aria-hidden="true"></span>
                            Jawa Timur · Wilayah layanan Phalamas
                        </span>

                        <a href="https://www.naturalearthdata.com/" class="underline decoration-slate-400 underline-offset-3 hover:text-[#075056]">
                            Data peta: Natural Earth
                        </a>
                    </figcaption>
                </figure>

                <div class="grid gap-4 md:grid-cols-3">
                    @foreach (['Probolinggo', 'Gresik', 'Surabaya'] as $city)
                        <a
                            href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($city . ', Jawa Timur, Indonesia') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-6 transition hover:border-[#075056]"
                        >
                            <span>
                                <strong class="block text-sm">
                                    {{ $city }}
                                </strong>

                                <small class="mt-1 block text-xs text-slate-500">
                                    Jawa Timur, Indonesia
                                </small>
                            </span>

                            <svg
                                class="size-5 shrink-0 text-[#FF5B04]"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                aria-hidden="true"
                            >
                                <path d="M6 18 18 6M6 6h12v12"/>
                            </svg>

                            <span class="sr-only">
                                Cari wilayah {{ $city }} di Google Maps, tab baru
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- NEWS --}}
        <section
            id="news"
            class="scroll-mt-28 bg-slate-50 pb-20 lg:pb-28"
        >
            <div class="mx-auto w-full max-w-7xl px-5 md:px-10">
                <div class="mb-9 flex flex-wrap items-end justify-between gap-5" data-reveal>
                    <h2 class="text-4xl leading-tight tracking-tight md:text-5xl">
                        Latest <strong>News</strong>
                    </h2>

                    <a
                        href="{{ route('company.news') }}"
                        class="inline-flex min-h-11 items-center gap-3 rounded-full border border-[#075056]/25 px-5 py-2.5 text-sm font-semibold text-[#075056] transition hover:border-[#075056] hover:bg-[#E4EEF0] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#075056]"
                    >
                        Lihat semua berita
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @forelse ($latestArticles as $article)
                        <x-news-card :article="$article" data-reveal="card" :data-reveal-delay="($loop->index % 3) * 75" />
                    @empty
                        <p class="col-span-full rounded-2xl border border-dashed border-[#075056]/25 bg-white px-6 py-10 text-center text-sm text-slate-600">
                            Belum ada berita terbaru.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- CALL TO ACTION --}}
        <section
            id="contact"
            class="scroll-mt-28 bg-[linear-gradient(to_bottom,#f8fafc_50%,#16232A_50%)] pt-8"
        >
            <div class="mx-auto w-full max-w-7xl px-5 md:px-10">
                <div class="grid overflow-hidden rounded-3xl bg-[#075056] text-white lg:grid-cols-2" data-reveal>
                    <div class="self-center px-7 py-10 sm:p-12 lg:p-14">
                        <h2 class="text-4xl font-semibold leading-tight tracking-tight md:text-5xl">
                            Let's get in touch.
                        </h2>

                        <p class="mt-5 max-w-md text-sm leading-7 text-white/85">
                            Mari bicarakan kebutuhan logistik bisnis Anda.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a
                                href="https://wa.me/6285312230433"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#E4EEF0] px-6 py-3 text-sm font-semibold text-[#075056] transition hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                            >
                                Hubungi via WhatsApp
                            </a>

                            <a
                                href="{{ route('company.services') }}"
                                class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/50 px-6 py-3 text-sm font-semibold transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                            >
                                Lihat layanan
                            </a>
                        </div>
                    </div>

                    <img
                        src="{{ asset('images/cargo-ship.webp') }}"
                        width="1200"
                        height="800"
                        loading="lazy"
                        alt="Ilustrasi kapal kargo melaju di laut"
                        class="h-56 w-full object-cover sm:h-72 lg:h-full"
                    >
                </div>
            </div>
        </section>

    </div>
@endsection
