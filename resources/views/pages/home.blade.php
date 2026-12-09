@extends('layouts.app')

@section('title', 'Beranda')

@php
    // Data contoh untuk tampilan homepage.
    $services = [
        [
            'title' => 'Distribusi Kargo Darat',
            'description' => 'Pengiriman dari pelabuhan menuju tujuan akhir dengan koordinasi yang terintegrasi.',
        ],
        [
            'title' => 'Cargo Handling',
            'description' => 'Penanganan berbagai jenis kargo dengan fokus pada keamanan dan kelancaran operasional.',
        ],
        [
            'title' => 'Receiving & Delivery',
            'description' => 'Penerimaan dan penyerahan kargo untuk mendukung kelancaran arus barang.',
        ],
        [
            'title' => 'Stevedoring',
            'description' => 'Layanan bongkar muat kapal dengan mengutamakan efisiensi, keselamatan, dan standar K3.',
        ],
    ];

    $benefits = [
        [
            'title' => 'Fast & Secure Delivery',
            'description' => 'Koordinasi pengiriman dengan perhatian pada keamanan kargo sepanjang perjalanan.',
        ],
        [
            'title' => 'Custom Shipping Plans',
            'description' => 'Perencanaan logistik sesuai jenis muatan dan kebutuhan bisnis Anda.',
        ],
        [
            'title' => 'Operational Support',
            'description' => 'Komunikasi yang terhubung untuk mendukung kelancaran kegiatan logistik.',
        ],
    ];

    $stripServices = [
        'Global Logistics',
        'Land Transport',
        'Cargo Handling',
        'Container Shipping',
        'Port Services',
        'Sea Freight',
    ];

    $aboutPhoto = 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80';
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

            <div class="mx-auto w-full max-w-7xl px-5 pb-20 pt-40 md:px-10" data-reveal>
                <p class="mb-7 text-xs tracking-[0.18em]">
                    <span class="mr-2 inline-block size-2 rounded-full bg-[#FF5B04]"></span>
                    PT. PHALAMAS WIRAMUSTI
                </p>

                <h1 class="max-w-4xl text-5xl font-semibold leading-[1.05] tracking-[-0.06em] sm:text-7xl lg:text-8xl">
                    Moving cargo.<br>

                    <span class="font-normal text-[#E4EEF0]">
                        Connecting
                    </span><br>

                    possibilities.
                </h1>

                <div class="mt-10 flex flex-wrap items-center gap-8">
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
        <section class="service-strip bg-[#FF5B04] text-[#16232A]" aria-label="Ringkasan layanan" data-service-strip>
            <div class="service-strip__viewport">
                <div class="service-strip__track">
                    @for ($copy = 0; $copy < 2; $copy++)
                        <ul
                            class="service-strip__list"
                            @if ($copy > 0) aria-hidden="true" @endif
                        >
                            @foreach ($stripServices as $service)
                                <li class="service-strip__item">
                                    {{ $service }}
                                    <span aria-hidden="true">✦</span>
                                </li>
                            @endforeach
                        </ul>
                    @endfor
                </div>
            </div>

            <button
                type="button"
                class="service-strip__toggle min-h-11 items-center rounded-lg border border-[#16232A]/25 px-3 text-xs font-semibold transition-colors hover:bg-[#16232A] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2"
                aria-label="Jeda animasi strip layanan"
                data-service-strip-toggle
            >
                Jeda
            </button>
        </section>

        {{-- ABOUT US --}}
        <section id="about" class="scroll-mt-28 bg-white py-20 lg:py-28" data-reveal>
            <div class="mx-auto grid w-full max-w-7xl items-center gap-14 px-5 md:px-10 lg:grid-cols-2 lg:gap-24">

                <div class="relative mx-auto w-full max-w-lg pb-8 pl-6 pt-8 sm:pl-10">
                    <div class="absolute inset-y-0 left-0 right-16 rounded-2xl bg-[#E4EEF0]"></div>

                    <img
                        src="{{ $aboutPhoto }}"
                        alt="Aktivitas logistik di pelabuhan, foto ilustrasi"
                        loading="lazy"
                        class="relative h-110 w-full rounded-2xl object-cover sm:h-130"
                    >

                    <div class="absolute bottom-24 right-12 rounded-2xl border border-slate-100 bg-white px-5 py-4 shadow-lg">
                        <p class="text-xs font-bold text-[#075056]">
                            Trusted Logistics Partner
                        </p>

                        <p class="mt-1 text-[10px] text-slate-500">
                            Built on trust. Driven by care.
                        </p>
                    </div>

                    <div class="absolute bottom-3 right-24 rounded-2xl border border-slate-100 bg-white px-5 py-4 shadow-lg">
                        <p class="text-xs font-bold text-[#075056]">
                            Seamless Shipping
                        </p>

                        <p class="mt-1 text-[10px] text-slate-500">
                            Moving cargo with confidence.
                        </p>
                    </div>
                </div>

                <div>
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
            class="mt-12 items-center justify-center gap-5 rounded-lg bg-[#075056] px-8 py-4 text-sm font-medium text-white transition hover:bg-[#FF5B04]  hover:text-white motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none lg:inline-flex"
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
        <div class="bg-[#075056] py-10 text-white">
            <div class="mx-auto grid w-full max-w-7xl grid-cols-3 divide-x divide-white/20 px-5 text-center md:px-10">
                @foreach ([
                    '24/7' => 'Operational support',
                    '03' => 'Locations in East Java',
                    'K3' => 'Safety in every operation',
                ] as $number => $caption)
                    <div class="px-2">
                        <p class="text-4xl tracking-tight md:text-6xl">
                            {{ $number }}
                        </p>

                        <p class="mt-3 text-[10px] text-white/70 md:text-sm">
                            {{ $caption }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- PARTNERSHIP --}}
        <section
            id="partnership"
            class="scroll-mt-28 bg-white py-20 lg:py-28"
        >
            <div class="mx-auto w-full max-w-7xl px-5 md:px-10">
                <div class="flex flex-col justify-between gap-6 md:flex-row">
                    <h2 class="text-4xl leading-tight tracking-tight md:text-5xl">
                        Our <strong>Partnership</strong>
                    </h2>

                    <p class="max-w-md text-sm leading-relaxed text-slate-600">
                        Growing together through strong connections.<br>
                        Kolaborasi untuk rantai logistik yang lebih terhubung.
                    </p>
                </div>

                {{-- Ganti kotak ini dengan logo mitra resmi. --}}
                <div class="mt-16 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                    @for ($i = 1; $i <= 6; $i++)
                        <div class="grid h-24 place-items-center rounded-xl border border-dashed border-slate-300 text-sm font-semibold text-slate-400">
                            Logo mitra {{ $i }}
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        {{-- SERVICES --}}
        <section
            id="services"
            class="scroll-mt-28 bg-[#E4EEF0] py-20 lg:py-28"
        >
            <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 md:px-10 lg:grid-cols-[0.9fr_1.4fr] lg:gap-20">
                <div>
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
                            class="rounded-2xl p-6 transition duration-200 hover:shadow-xl hover:shadow-[#075056]/10 motion-safe:hover:-translate-y-1 motion-reduce:transition-none {{ in_array($loop->index, [1, 2]) ? 'bg-[#075056] text-white' : 'bg-white text-[#16232A]' }}"
                        >
                            <span class="inline-grid size-10 place-items-center rounded-full border border-current/30 text-xs">
                                0{{ $loop->iteration }}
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
            class="relative isolate scroll-mt-28 overflow-hidden bg-[#16232A] py-20 text-white lg:py-28"
        >
            <img
                src="{{ asset('images/Why Choose Us.jpg') }}"
                alt="Why Choose Us"
                loading="lazy"
                class="absolute inset-0 -z-20 h-full w-full object-cover"
            >

            <div class="pointer-events-none absolute inset-0 -z-10 bg-linear-to-b from-[#16232A]/95 via-[#16232A]/50 to-[#16232A]/80"></div>

            <div class="mx-auto w-full max-w-7xl px-5 md:px-10">
                <div class="flex flex-col items-start justify-between gap-7 lg:flex-row">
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

                <div class="mt-36 grid gap-4 md:grid-cols-3">
                    @foreach ($benefits as $benefit)
                        <article class="rounded-2xl border border-white/40 bg-[#16232A]/70 p-7 backdrop-blur-md transition hover:bg-amber-600 hover:border-none">
                            <svg
                                class="mb-5 size-8"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                aria-hidden="true"
                            >
                                <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/>
                                <path d="m8 12 3 3 5-6"/>
                            </svg>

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

                <figure class="my-10 overflow-hidden rounded-3xl border border-[#075056]/15 bg-white">
                    <div class="grid gap-px bg-[#075056]/15 md:grid-cols-[3fr_2fr]">
                        <div class="relative bg-[#E7F1F2]">
                            <img
                                src="{{ asset('images/map-indonesia.webp') }}"
                                width="1360"
                                height="650"
                                loading="lazy"
                                alt="Peta Indonesia dengan penanda wilayah layanan di Jawa Timur"
                                class="h-full w-full object-contain"
                            >
                            <span class="absolute left-3 top-3 rounded-lg bg-white/90 px-2.5 py-1.5 text-xs font-semibold text-[#075056] sm:left-5 sm:top-5">
                                Indonesia
                            </span>
                        </div>

                        <div class="relative bg-[#E7F1F2]">
                            <img
                                src="{{ asset('images/map-east-java.webp') }}"
                                width="920"
                                height="550"
                                loading="lazy"
                                alt="Pembesaran Jawa Timur dengan tiga penanda hijau di Gresik, Surabaya, dan Probolinggo"
                                class="h-full w-full object-contain"
                            >
                            <span class="absolute left-3 top-3 rounded-lg bg-[#075056] px-2.5 py-1.5 text-xs font-semibold text-white sm:left-5 sm:top-5">
                                Jawa Timur
                            </span>
                        </div>
                    </div>

                    <figcaption class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-3 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-[#075056]" aria-hidden="true"></span>
                            Kota layanan Phalamas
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
                        <x-news-card :article="$article" />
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
