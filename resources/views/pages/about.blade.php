@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    @php
        $facts = [
            ['03', 'Pelabuhan di Jawa Timur'],
            ['04', 'Layanan utama'],
            ['24 jam', 'Komunikasi kemitraan'],
            ['K3', 'Prioritas operasional'],
        ];

        $values = [
            [
                'Keselamatan',
                'M12 22s7-3 7-10V5l-7-3-7 3v7c0 7 7 10 7 10Z M9 12l2 2 4-4',
                'Melindungi tenaga kerja, muatan, dan lingkungan maritim melalui SOP, alat pelindung diri, serta pengarahan sebelum bekerja.',
            ],
            [
                'Integritas',
                'M8 3h8l4 4v14H4V3h4Zm8 0v5h4M8 12h8m-8 4h5',
                'Menjaga transparansi, kepatuhan hukum, dan komitmen terhadap setiap kesepakatan kerja.',
            ],
            [
                'Kecepatan & Ketepatan',
                'M14 2 5 13h6l-1 9 9-11h-6l1-9Z',
                'Mengatur pergerakan kargo secara terencana untuk mendukung efisiensi waktu dan penanganan yang tepat.',
            ],
            [
                'Kemitraan',
                'M3 9V6l4-2 4 3m10 2V6l-4-2-5 3-3 3a2 2 0 0 0 3 2l2-2 6 5-5 5-8-5-4-2V9m18 0v4l-2 2m-8 1 4 3',
                'Membangun hubungan jangka panjang dengan pemilik barang, perusahaan pelayaran, dan pemangku kepentingan pelabuhan.',
            ],
        ];
    @endphp

    <div class="bg-[#E4EEF0]/40 pb-20 pt-32 text-[#16232A]">

        {{-- INTRO --}}
        <section class="mx-auto max-w-7xl px-5 md:px-10">
            <div class="mx-auto max-w-3xl text-center" data-reveal="hero">
                <p class="text-sm font-semibold uppercase tracking-widest text-[#075056]">
                    Tentang Phalamas
                </p>

                <h1 class="mt-4 text-4xl font-semibold leading-tight tracking-tight md:text-6xl">
                    Menghubungkan pelabuhan, menggerakkan bisnis.
                </h1>

                <p class="mt-6 text-base leading-relaxed text-[#16232A]/70 md:text-lg">
                    PT Phalamas Wiramusti menghadirkan jasa bongkar muat
                    dan logistik maritim terintegrasi di pelabuhan
                    strategis Jawa Timur.
                </p>
            </div>

            <figure class="mt-12 overflow-hidden rounded-3xl bg-[#075056]" data-reveal="image">
                <img
                    src="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1800&q=85"
                    alt="Ilustrasi kapal dan aktivitas logistik di kawasan pelabuhan"
                    class="h-72 w-full object-cover md:h-120"
                    fetchpriority="high"
                >

                <figcaption class="px-5 py-3 text-xs text-white/80">
                    Foto ilustrasi kegiatan maritim.
                </figcaption>
            </figure>

            <dl class="mt-5 grid grid-cols-2 gap-6 rounded-3xl bg-white p-7 md:grid-cols-4 md:p-10" data-reveal>
                @foreach ($facts as [$number, $label])
                    <div>
                        <dt class="text-sm text-[#16232A]/65">
                            {{ $label }}
                        </dt>

                        <dd class="mt-2 text-3xl font-semibold text-[#075056]">
                            {{ $number }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- CERITA PERUSAHAAN --}}
        <section
            class="mx-auto mt-16 grid max-w-7xl items-center gap-10 px-5 md:px-10 lg:grid-cols-2 lg:gap-16"
        >
            <img
                src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1000&q=85"
                alt="Ilustrasi penanganan peti kemas untuk distribusi barang"
                loading="lazy"
                class="h-96 w-full rounded-3xl bg-[#E4EEF0] object-cover lg:h-120"
                data-reveal="image"
            >

            <div data-reveal="right">
                <p class="text-sm font-semibold uppercase tracking-widest text-[#075056]">
                    Mitra di setiap pergerakan
                </p>

                <h2 class="mt-4 text-3xl font-semibold leading-tight md:text-4xl">
                    Penanganan kargo yang terencana, dari kapal hingga tujuan.
                </h2>

                <p class="mt-6 leading-relaxed text-[#16232A]/70">
                    Kami melayani bongkar muat di Tanjung Tembaga,
                    Probolinggo; Gresik, termasuk kawasan JIIPE;
                    serta Tanjung Perak, Surabaya. Setiap wilayah memiliki
                    karakter muatan dan kebutuhan operasional yang berbeda.
                </p>

                <p class="mt-4 leading-relaxed text-[#16232A]/70">
                    Dengan tenaga kerja pelabuhan bersertifikat,
                    mandor berpengalaman, dan kesiapan peralatan sesuai
                    kebutuhan, kami mendukung penanganan curah kering,
                    general cargo, kargo karungan, serta project cargo.
                </p>

                <a
                    href="{{ route('company.services') }}"
                    class="mt-7 inline-flex items-center gap-3 rounded-lg bg-[#075056] px-6 py-3 font-medium text-white transition hover:bg-[#FF5B04]"
                >
                    Kenali layanan kami
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>

        {{-- VISI DAN MISI --}}
        <section id="visi-misi" class="mx-auto mt-20 max-w-7xl scroll-mt-28 px-5 md:px-10" aria-labelledby="vision-mission-title">
            <header class="grid items-end gap-4 lg:grid-cols-[1.15fr_1fr] lg:gap-12" data-reveal>
                <h2 id="vision-mission-title" class="text-3xl font-semibold leading-tight tracking-tight md:text-4xl">
                    Visi dan misi Phalamas
                </h2>

                <p class="max-w-lg leading-relaxed text-[#16232A]/75">
                    Kami berupaya memperlancar arus kargo di pelabuhan Jawa Timur
                    dengan mengutamakan keselamatan kerja.
                </p>
            </header>

            <div class="mt-7 grid gap-4 lg:grid-cols-[1.15fr_1fr] lg:gap-5">
                <figure class="relative isolate flex min-h-80 items-end overflow-hidden rounded-3xl bg-[#16232A] lg:min-h-112" data-reveal="image">
                    <img
                        src="{{ asset('images/vision-mission-port.webp') }}"
                        width="1200"
                        height="800"
                        loading="lazy"
                        alt="Ilustrasi dua petugas pelabuhan meninjau rencana penanganan kargo"
                        class="absolute inset-0 -z-20 size-full object-cover"
                    >
                    <div class="absolute inset-0 -z-10 bg-linear-to-t from-[#16232A] via-[#16232A]/15 to-transparent" aria-hidden="true"></div>

                    <figcaption class="p-6 text-sm font-medium leading-relaxed text-white sm:p-8">
                        Koordinasi lapangan untuk mendukung bongkar muat yang aman dan terencana.
                    </figcaption>
                </figure>

                <div class="grid gap-4 lg:gap-5">
                    <article class="rounded-3xl border border-[#075056]/10 bg-[#E4EEF0] p-6 sm:p-8" data-reveal>
                        <h3 class="text-xl font-semibold tracking-tight text-[#075056]">
                            Misi kami
                        </h3>

                        <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-relaxed text-[#16232A]/80 marker:text-[#075056] sm:text-base">
                            <li>Mendorong efisiensi logistik dan mengurangi waktu sandar melalui penanganan kargo yang efektif.</li>
                            <li>Mengutamakan K3 dengan target nihil kecelakaan kerja.</li>
                            <li>Membangun sistem kerja yang adaptif, transparan, dan profesional.</li>
                            <li>Memperkuat sinergi dengan otoritas dan seluruh pemangku kepentingan pelabuhan.</li>
                        </ul>
                    </article>

                    <article class="rounded-3xl bg-[#075056] p-6 text-white sm:p-8" data-reveal>
                        <h3 class="text-xl font-semibold tracking-tight">
                            Visi kami
                        </h3>

                        <p class="mt-3 leading-relaxed text-white/90">
                            Menjadi mitra maritim terkemuka yang diakui atas keandalan,
                            kecepatan kerja, dan komitmen terhadap keselamatan.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- NILAI PERUSAHAAN --}}
        <section id="nilai-utama" class="mx-auto mt-20 max-w-7xl scroll-mt-28 px-5 md:px-10" aria-labelledby="company-values-title">
            <header class="grid items-end gap-4 lg:grid-cols-[1.15fr_1fr] lg:gap-12" data-reveal>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#075056]">
                        Nilai utama
                    </p>

                    <h2 id="company-values-title" class="mt-3 text-3xl font-semibold leading-tight tracking-tight md:text-4xl">
                        Landasan dalam setiap pekerjaan
                    </h2>
                </div>

                <p class="max-w-lg leading-relaxed text-[#16232A]/75">
                    Kepercayaan dibangun melalui cara kami bekerja,
                    berkomunikasi, dan menjaga setiap muatan.
                </p>
            </header>

            <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($values as [$title, $iconPath, $description])
                    <article
                        class="flex flex-col rounded-2xl border border-[#075056]/40 bg-[#16232A] p-6 text-white transition-colors hover:bg-[#075056]"
                        data-reveal="card"
                        data-reveal-delay="{{ $loop->index * 65 }}"
                    >
                        <span class="grid size-11 place-items-center rounded-xl bg-[#E4EEF0] text-[#075056]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $iconPath }}" />
                            </svg>
                        </span>

                        <h3 class="mt-5 text-lg font-semibold leading-snug">
                            {{ $title }}
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-white/80">
                            {{ $description }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
