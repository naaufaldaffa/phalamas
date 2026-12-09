@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    @php
        $services = [
            [
                'Stevedoring',
                'Pemindahan muatan dari palka kapal ke dermaga atau sebaliknya menggunakan crane kapal maupun crane darat, dengan penataan muatan yang memperhatikan stabilitas kapal.',
                'Kapal ↔ Dermaga',
                'M3 10h18l-2-3H5l-2 3Zm5 0v11m-4 0h8m5-11v4a2 2 0 1 1-2 2M5 7l3-4 11 4M3 21h18',
            ],
            [
                'Cargodoring',
                'Pemindahan muatan dari dermaga ke gudang atau lapangan penumpukan di dalam pelabuhan. Penataan dilakukan secara sistematis untuk memudahkan identifikasi dan mencegah kerusakan.',
                'Dermaga ↔ Area penumpukan',
                'M3 9l9-5 9 5v11H3V9Zm4 11v-8h10v8M7 16h10m-5-4v8',
            ],
            [
                'Receiving & Delivery',
                'Penerimaan kargo darat sebelum proses pemuatan, serta penyerahan muatan dari gudang atau lapangan kepada pemilik barang melalui angkutan lanjutan.',
                'Penerimaan ↔ Penyerahan',
                'm3 7 9-4 9 4-9 4-9-4Zm0 0v10l9 4 9-4V7M12 11v10M7.5 5l9 4',
            ],
            [
                'Distribusi Kargo Darat',
                'Pengangkutan lanjutan dari pelabuhan menuju fasilitas produksi, gudang, atau pabrik dengan pengawasan operasional yang terintegrasi.',
                'Pelabuhan → Tujuan darat',
                'M6 17H3V5h12v12m0-8h4l3 4v4h-2m-10 0h6m-1-4h7M10 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm10 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z',
            ],
        ];

        $cargoes = [
            [
                'Curah Kering',
                'Pupuk, batu bara, klinker, semen curah, dan bahan baku industri.',
                'dry-bulk',
                'Timbunan batu bara dan konveyor di terminal curah',
                'Muatan ditangani tanpa kemasan. Rencana bongkar muat mempertimbangkan jenis komoditas, alat yang tersedia, dan pengendalian debu atau tumpahan.',
                'bg-[#075056]',
            ],
            [
                'General Cargo',
                'Baja, pipa, kayu gelondongan, serta material konstruksi.',
                'general-cargo',
                'Bundel pipa baja yang ditata di dermaga',
                'Pipa, baja, dan material satuan memerlukan titik angkat serta penataan yang sesuai dengan bentuk dan bobot barang agar aman saat dipindahkan.',
                'bg-[#16232A]',
            ],
            [
                'Kargo Karungan',
                'Semen sak, beras, gula, dan komoditas pangan lainnya.',
                'bagged-cargo',
                'Karung putih yang ditumpuk di palet pada gudang terminal',
                'Kondisi kemasan dan susunan tumpukan diperhatikan selama pemindahan. Komoditas yang sensitif terhadap kelembapan memerlukan area yang sesuai.',
                'bg-[#075056]',
            ],
            [
                'Project Cargo',
                'Alat berat, mesin pabrik, transformator, dan instalasi industri.',
                'project-cargo',
                'Transformator industri yang terikat pada trailer di pelabuhan',
                'Dimensi, berat, dan titik angkat diperiksa untuk menentukan kebutuhan alat, penempatan muatan, dan akses angkutan lanjutan.',
                'bg-[#16232A]',
            ],
        ];
    @endphp

    <div class="bg-white pb-20 pt-32 text-[#16232A]">

        {{-- HERO --}}
        <section class="mx-auto max-w-7xl px-5 md:px-10">
            <div class="mx-auto max-w-3xl text-center" data-reveal="hero">
                <p class="text-sm font-semibold uppercase tracking-widest text-[#075056]">
                    Layanan kami
                </p>

                <h1 class="mt-4 text-4xl font-semibold leading-tight tracking-tight md:text-6xl">
                    Satu alur logistik. Banyak kebutuhan terlayani.
                </h1>

                <p class="mt-6 text-base leading-relaxed text-[#16232A]/70 md:text-lg">
                    Dari bongkar muat kapal hingga distribusi darat,
                    PT Phalamas Wiramusti membantu pergerakan kargo Anda
                    melalui pelabuhan strategis Jawa Timur.
                </p>

                <a
                    href="https://wa.me/6285312230433"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-7 inline-flex items-center gap-3 rounded-full bg-[#FF5B04] px-6 py-3 font-semibold text-white transition hover:bg-[#075056]"
                >
                    Diskusikan kebutuhan Anda
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="mt-12 grid gap-5 lg:grid-cols-3">
                <figure class="relative overflow-hidden rounded-3xl bg-[#16232A] lg:col-span-2" data-reveal="image">
                    <img
                        src="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1400&q=85"
                        alt="Ilustrasi kapal pengangkut barang di kawasan pelabuhan"
                        class="h-80 w-full object-cover lg:h-full lg:min-h-100"
                        fetchpriority="high"
                    >

                    <figcaption class="absolute inset-x-0 bottom-0 bg-linear-to-t from-[#16232A] to-transparent px-6 pb-5 pt-16 text-sm text-white">
                        Foto ilustrasi aktivitas logistik maritim.
                    </figcaption>
                </figure>

                <aside class="flex flex-col justify-between rounded-3xl bg-[#075056] p-8 text-white" data-reveal="right">
                    <div>
                        <p class="text-sm uppercase tracking-widest text-white/65">
                            Jangkauan operasional
                        </p>

                        <h2 class="mt-4 text-3xl font-semibold">
                            Tiga pelabuhan.<br>
                            Satu komitmen.
                        </h2>

                        <ul class="mt-6 space-y-4 text-sm leading-relaxed">
                            <li class="border-t border-white/20 pt-4">
                                <strong class="block font-semibold">
                                    Probolinggo
                                </strong>
                                <span class="text-white/70">
                                    Pelabuhan Tanjung Tembaga
                                </span>
                            </li>

                            <li class="border-t border-white/20 pt-4">
                                <strong class="block font-semibold">
                                    Gresik
                                </strong>
                                <span class="text-white/70">
                                    Terminal umum dan kawasan JIIPE
                                </span>
                            </li>

                            <li class="border-t border-white/20 pt-4">
                                <strong class="block font-semibold">
                                    Surabaya
                                </strong>
                                <span class="text-white/70">
                                    Pelabuhan Tanjung Perak
                                </span>
                            </li>
                        </ul>
                    </div>

                    <p class="mt-6 text-sm text-white/70">
                        Penanganan disesuaikan dengan karakter muatan
                        dan kebutuhan setiap kegiatan.
                    </p>
                </aside>
            </div>
        </section>

        {{-- LAYANAN UTAMA --}}
        <section
            id="layanan-utama"
            class="mx-auto mt-20 max-w-7xl scroll-mt-28 px-5 md:px-10"
        >
            <div class="max-w-2xl" data-reveal>
                <p class="text-sm font-semibold uppercase tracking-widest text-[#075056]">
                    Apa yang kami kerjakan
                </p>

                <h2 class="mt-4 text-3xl font-semibold md:text-4xl">
                    Empat layanan yang saling terhubung.
                </h2>
            </div>

            <div class="mt-9 grid gap-5 md:grid-cols-2">
                @foreach ($services as [$title, $description, $flow, $iconPath])
                    <article
                        class="flex flex-col rounded-3xl border border-[#16232A]/10 bg-[#E4EEF0]/25 p-7 transition duration-300 hover:border-[#075056]/40 hover:bg-[#E4EEF0] md:p-9"
                        data-reveal="card"
                        data-reveal-delay="{{ ($loop->index % 2) * 85 }}"
                    >
                        <span class="grid size-14 place-items-center rounded-2xl bg-[#075056]/10 text-[#075056]">
                            <svg
                                class="size-7"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="{{ $iconPath }}" />
                            </svg>
                        </span>

                        <h3 class="mt-6 text-2xl font-semibold">
                            {{ $title }}
                        </h3>

                        <p class="mb-6 mt-4 flex-1 leading-relaxed text-[#16232A]/70">
                            {{ $description }}
                        </p>

                        <p class="border-t border-[#16232A]/10 pt-5 text-sm font-semibold text-[#075056]">
                            {{ $flow }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- JENIS KARGO --}}
        <section id="karakter-muatan" class="mt-20 scroll-mt-28 bg-[#E4EEF0]/45" aria-labelledby="cargo-title">
            <div class="relative isolate overflow-hidden">
                <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-76 bg-linear-to-br from-[#16232A] to-[#075056] sm:h-82" aria-hidden="true"></div>

                <div class="mx-auto max-w-7xl px-5 pb-12 pt-10 md:px-10 md:pt-14">
                    <header class="mb-8 max-w-2xl text-white" data-reveal>
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#E4EEF0]">
                            Karakter muatan
                        </p>

                        <h2 id="cargo-title" class="mt-3 text-3xl font-semibold leading-tight tracking-tight md:text-4xl">
                            Setiap kargo membutuhkan penanganan yang tepat.
                        </h2>
                    </header>

                    <div class="cargo-cards grid gap-4 sm:grid-cols-2 lg:gap-5">
                        @foreach ($cargoes as [$title, $description, $image, $alt, $detail, $color])
                            <article
                                class="cargo-card group min-w-0 overflow-hidden rounded-2xl bg-white shadow-lg shadow-[#16232A]/10 hover:shadow-xl hover:shadow-[#075056]/15"
                                data-reveal="card"
                                data-reveal-delay="{{ ($loop->index % 4) * 65 }}"
                                data-cargo-card
                            >
                                <div class="relative isolate h-48 w-full overflow-hidden {{ $color }} sm:h-52">
                                    <img
                                        src="{{ asset('images/cargo-' . $image . '.webp') }}"
                                        alt="{{ $alt }}"
                                        loading="lazy"
                                        class="absolute inset-0 size-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105 motion-safe:group-focus-within:scale-105"
                                    >
                                </div>

                                <div class="px-5 py-5">
                                    <h3 class="text-xl font-semibold tracking-tight text-[#075056]">
                                        {{ $title }}
                                    </h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600 lg:min-h-16">
                                        {{ $description }}
                                    </p>

                                    <details class="group/detail mt-4 border-t border-[#075056]/10">
                                        <summary class="flex min-h-11 cursor-pointer items-center justify-between gap-2 rounded-sm text-sm font-semibold text-[#075056] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#075056]">
                                            <span>Detail penanganan <span class="sr-only">{{ $title }}</span></span>
                                            @svg('heroicon-o-chevron-down', 'size-4 shrink-0 group-open/detail:rotate-180 motion-safe:transition-transform', ['aria-hidden' => 'true'])
                                        </summary>
                                        <p class="pb-1 text-sm leading-relaxed text-slate-600">{{ $detail }}</p>
                                    </details>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- KONTAK --}}
        <section class="mx-auto mt-16 max-w-7xl px-5 md:px-10" aria-labelledby="services-contact-title" data-reveal>
            <div class="grid overflow-hidden rounded-3xl bg-[#16232A] text-white lg:grid-cols-[6fr_5fr]">
                <div class="self-center p-7 sm:p-12 lg:p-14">
                    <h2 id="services-contact-title" class="max-w-xl text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                        Rencanakan penanganan kargo bersama tim Phalamas.
                    </h2>

                    <p class="mt-5 max-w-md leading-relaxed text-white/80">
                        Sampaikan jenis muatan, pelabuhan, dan jadwal pengiriman.
                        Tim kami akan membantu menentukan layanan yang sesuai.
                    </p>

                    <a
                        href="https://wa.me/6285312230433"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-8 inline-flex min-h-12 items-center gap-3 rounded-xl bg-[#E4EEF0] px-5 py-3 text-sm font-semibold text-[#075056] transition hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                    >
                        Hubungi via WhatsApp
                        <span aria-hidden="true">→</span>
                    </a>

                    <p class="mt-3 text-sm text-white/70">
                        0853 1223 0433
                    </p>
                </div>

                <img
                    src="{{ asset('images/port-operations.webp') }}"
                    width="1200"
                    height="800"
                    loading="lazy"
                    alt="Ilustrasi bongkar muat peti kemas di terminal pelabuhan"
                    class="h-56 w-full object-cover sm:h-72 lg:h-full"
                >
            </div>
        </section>
    </div>
@endsection
