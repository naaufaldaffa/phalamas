@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    @php
        $services = [
            [
                'Stevedoring',
                'Pemindahan muatan dari palka kapal ke dermaga atau sebaliknya menggunakan crane kapal maupun crane darat, dengan penataan muatan yang memperhatikan stabilitas kapal.',
                'Kapal ↔ Dermaga',
            ],
            [
                'Cargodoring',
                'Pemindahan muatan dari dermaga ke gudang atau lapangan penumpukan di dalam pelabuhan. Penataan dilakukan secara sistematis untuk memudahkan identifikasi dan mencegah kerusakan.',
                'Dermaga ↔ Area penumpukan',
            ],
            [
                'Receiving & Delivery',
                'Penerimaan kargo darat sebelum proses pemuatan, serta penyerahan muatan dari gudang atau lapangan kepada pemilik barang melalui angkutan lanjutan.',
                'Penerimaan ↔ Penyerahan',
            ],
            [
                'Distribusi Kargo Darat',
                'Pengangkutan lanjutan dari pelabuhan menuju fasilitas produksi, gudang, atau pabrik dengan pengawasan operasional yang terintegrasi.',
                'Pelabuhan → Tujuan darat',
            ],
        ];

        $cargoes = [
            [
                'Curah Kering',
                'Pupuk, batu bara, klinker, semen curah, dan bahan baku industri.',
            ],
            [
                'General Cargo',
                'Baja, pipa, kayu gelondongan, serta material konstruksi.',
            ],
            [
                'Kargo Karungan',
                'Semen sak, beras, gula, dan komoditas pangan lainnya.',
            ],
            [
                'Project Cargo',
                'Alat berat, mesin pabrik, transformator, dan instalasi industri.',
            ],
        ];
    @endphp

    <div class="bg-white pb-20 pt-32 text-[#16232A]">

        {{-- HERO --}}
        <section class="mx-auto max-w-7xl px-5 md:px-10">
            <div class="mx-auto max-w-3xl text-center" data-reveal>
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

            <div class="mt-12 grid gap-5 lg:grid-cols-3" data-reveal>
                <figure class="relative overflow-hidden rounded-3xl bg-[#16232A] lg:col-span-2">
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

                <aside class="flex flex-col justify-between rounded-3xl bg-[#075056] p-8 text-white">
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
                @foreach ($services as [$title, $description, $flow])
                    <article
                        class="group flex flex-col rounded-3xl border border-[#16232A]/10 bg-[#E4EEF0]/25 p-7 transition duration-300 hover:border-[#075056]/40 hover:bg-[#E4EEF0] md:p-9"
                        data-reveal
                    >
                        <div class="flex items-center justify-between gap-4">
                            <span class="flex size-12 items-center justify-center rounded-2xl bg-[#FF5B04]/10 font-semibold text-[#FF5B04]">
                                0{{ $loop->iteration }}
                            </span>

                            <span
                                aria-hidden="true"
                                class="text-2xl text-[#075056] transition motion-safe:group-hover:translate-x-1"
                            >
                                →
                            </span>
                        </div>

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
        <section class="mx-auto mt-20 max-w-7xl px-5 md:px-10" data-reveal>
            <div class="rounded-3xl bg-[#16232A] p-8 text-white md:p-12">
                <p class="text-sm font-semibold uppercase tracking-widest text-[#FF5B04]">
                    Karakter muatan
                </p>

                <h2 class="mt-4 text-3xl font-semibold md:text-4xl">
                    Setiap kargo membutuhkan penanganan yang tepat.
                </h2>

                <div class="mt-9 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($cargoes as [$title, $description])
                        <div class="border-t border-white/20 pt-5">
                            <h3 class="text-lg font-semibold">
                                {{ $title }}
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-white/65">
                                {{ $description }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- KONTAK --}}
        <section class="mx-auto mt-16 max-w-7xl px-5 md:px-10" data-reveal>
            <div class="grid items-center gap-8 rounded-3xl bg-[#E4EEF0] p-8 md:p-12 lg:grid-cols-2">
                <div>
                    <h2 class="text-3xl font-semibold">
                        Siap merencanakan pergerakan kargo Anda?
                    </h2>

                    <p class="mt-4 leading-relaxed text-[#16232A]/70">
                        Sampaikan jenis muatan, lokasi pelabuhan, dan
                        rencana jadwal. Tim kami akan membantu membahas
                        kebutuhan operasionalnya.
                    </p>
                </div>

                <div class="lg:text-right">
                    <a
                        href="https://wa.me/6285312230433"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-3 rounded-full bg-[#075056] px-7 py-4 font-semibold text-white transition hover:bg-[#16232A]"
                    >
                        Hubungi tim Phalamas
                        <span aria-hidden="true">→</span>
                    </a>

                    <p class="mt-3 text-sm text-[#16232A]/60">
                        WhatsApp: 0853 1223 0433
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection
