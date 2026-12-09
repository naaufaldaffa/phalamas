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
                'Melindungi tenaga kerja, muatan, dan lingkungan maritim melalui SOP, alat pelindung diri, serta pengarahan sebelum bekerja.',
            ],
            [
                'Integritas',
                'Menjaga transparansi, kepatuhan hukum, dan komitmen terhadap setiap kesepakatan kerja.',
            ],
            [
                'Kecepatan & Ketepatan',
                'Mengatur pergerakan kargo secara terencana untuk mendukung efisiensi waktu dan penanganan yang tepat.',
            ],
            [
                'Kemitraan',
                'Membangun hubungan jangka panjang dengan pemilik barang, perusahaan pelayaran, dan pemangku kepentingan pelabuhan.',
            ],
        ];
    @endphp

    <div class="bg-[#E4EEF0]/40 pb-20 pt-32 text-[#16232A]">

        {{-- INTRO --}}
        <section class="mx-auto max-w-7xl px-5 md:px-10">
            <div class="mx-auto max-w-3xl text-center" data-reveal>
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

            <figure class="mt-12 overflow-hidden rounded-3xl bg-[#075056]" data-reveal>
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
            data-reveal
        >
            <img
                src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1000&q=85"
                alt="Ilustrasi penanganan peti kemas untuk distribusi barang"
                loading="lazy"
                class="h-96 w-full rounded-3xl bg-[#E4EEF0] object-cover lg:h-120"
            >

            <div>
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
        <section
            class="mx-auto mt-16 grid max-w-7xl gap-6 px-5 md:px-10 lg:grid-cols-2"
            data-reveal
        >
            <div class="rounded-3xl bg-[#075056] p-8 text-white md:p-10">
                <p class="text-sm font-medium uppercase tracking-widest text-white/70">
                    Visi kami
                </p>

                <h2 class="mt-5 text-xl font-medium leading-relaxed">
                    Menjadi mitra maritim terkemuka yang diakui atas
                    keandalan, kecepatan kerja, dan komitmen terhadap
                    keselamatan.
                </h2>
            </div>

            <div class="rounded-3xl bg-white p-8 md:p-10">
                <h2 class="text-2xl font-semibold">
                    Misi yang kami jalankan
                </h2>

                <ul class="mt-5 list-disc space-y-3 pl-5 leading-relaxed text-[#16232A]/75 marker:text-[#FF5B04]">
                    <li>
                        Mendorong efisiensi logistik dan mengurangi waktu
                        sandar melalui penanganan kargo yang efektif.
                    </li>
                    <li>
                        Mengutamakan K3 dengan target nihil kecelakaan kerja.
                    </li>
                    <li>
                        Membangun sistem kerja yang adaptif, transparan,
                        dan profesional.
                    </li>
                    <li>
                        Memperkuat sinergi dengan otoritas dan seluruh
                        pemangku kepentingan pelabuhan.
                    </li>
                </ul>
            </div>
        </section>

        {{-- NILAI PERUSAHAAN --}}
        <section class="mx-auto mt-16 max-w-7xl px-5 md:px-10" data-reveal>
            <div class="rounded-3xl bg-[#16232A] p-8 text-white md:p-12">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-widest text-[#FF5B04]">
                        Nilai utama
                    </p>

                    <h2 class="mt-4 text-3xl font-semibold md:text-4xl">
                        Landasan dalam setiap pekerjaan.
                    </h2>

                    <p class="mt-4 leading-relaxed text-white/65">
                        Kepercayaan dibangun melalui cara kami bekerja,
                        berkomunikasi, dan menjaga setiap muatan.
                    </p>
                </div>

                <div class="mt-10 grid gap-8 md:grid-cols-2">
                    @foreach ($values as [$title, $description])
                        <article class="border-t border-white/15 pt-6">
                            <p class="text-sm font-semibold text-[#FF5B04]">
                                0{{ $loop->iteration }}
                            </p>

                            <h3 class="mt-3 text-xl font-semibold">
                                {{ $title }}
                            </h3>

                            <p class="mt-3 leading-relaxed text-white/65">
                                {{ $description }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
