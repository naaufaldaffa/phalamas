@extends('layouts.app')

@section('title', 'Legalitas & Kepatuhan')

@section('content')
    @php
        // Isi image dan pdf setelah salinan publik dokumen tersedia.
        $documents = [
            [
                'name' => 'Izin Usaha Perusahaan Bongkar Muat',
                'type' => 'Perizinan usaha',
                'description' => 'Dasar perizinan kegiatan jasa bongkar muat dari instansi perhubungan.',
                'image' => null,
                'pdf' => null,
            ],
            [
                'name' => 'Nomor Induk Berusaha',
                'type' => 'Identitas berusaha',
                'description' => 'Identitas perusahaan dan kelengkapan perizinan berusaha berbasis risiko.',
                'image' => null,
                'pdf' => null,
            ],
            [
                'name' => 'Keanggotaan APBMI',
                'type' => 'Asosiasi industri',
                'description' => 'Keanggotaan Asosiasi Perusahaan Bongkar Muat Indonesia.',
                'image' => null,
                'pdf' => null,
            ],
            [
                'name' => 'SOP Keselamatan Kerja',
                'type' => 'Dokumen operasional',
                'description' => 'Pedoman kerja, penggunaan APD, dan pengarahan keselamatan sebelum pekerjaan dimulai.',
                'image' => null,
                'pdf' => null,
            ],
        ];
    @endphp

    <div class="bg-[#E4EEF0]/35 pb-20 pt-32 text-[#16232A]">

        {{-- INTRO --}}
        <section class="mx-auto max-w-7xl px-5 md:px-10">
            <div class="mx-auto max-w-3xl text-center" data-reveal>
                <p class="text-sm font-semibold uppercase tracking-widest text-[#075056]">
                    Legal & compliance
                </p>

                <h1 class="mt-4 text-4xl font-semibold leading-tight tracking-tight md:text-6xl">
                    Kepercayaan berawal dari kepatuhan.
                </h1>

                <p class="mt-6 leading-relaxed text-[#16232A]/70">
                    PT Phalamas Wiramusti menempatkan legalitas usaha,
                    integritas operasional, dan keselamatan kerja
                    sebagai landasan layanan bongkar muat.
                </p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-[1.2fr_1fr]" data-reveal>
                <div class="rounded-3xl bg-[#075056] p-8 text-white md:p-12">
                    <p class="text-sm uppercase tracking-widest text-white/70">
                        Komitmen perusahaan
                    </p>

                    <h2 class="mt-5 text-3xl font-semibold leading-tight">
                        Tertib dalam perizinan.<br>
                        Bertanggung jawab dalam pekerjaan.
                    </h2>

                    <p class="mt-5 leading-relaxed text-white/75">
                        Kegiatan operasional mengikuti regulasi Kantor
                        Kesyahbandaran dan Otoritas Pelabuhan pada setiap
                        wilayah kerja, disertai penerapan prosedur K3
                        di lapangan.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        'Perizinan usaha' => 'Landasan kegiatan bongkar muat.',
                        'Keanggotaan APBMI' => 'Keterhubungan dengan asosiasi industri.',
                        'Prosedur K3' => 'APD, SOP, dan pengarahan kerja.',
                        'Kepatuhan wilayah' => 'Mengikuti ketentuan otoritas pelabuhan.',
                    ] as $title => $description)
                        <article class="rounded-2xl border border-[#075056]/10 bg-white p-6">
                            <h3 class="font-semibold text-[#075056]">
                                {{ $title }}
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-[#16232A]/65">
                                {{ $description }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- DOKUMEN --}}
        <section class="mx-auto mt-20 max-w-7xl px-5 md:px-10">
            <h2 class="text-3xl font-semibold" data-reveal>
                Dokumen perusahaan
            </h2>

            <p class="mt-3 max-w-2xl leading-relaxed text-[#16232A]/65">
                Informasi perizinan dan keanggotaan perusahaan.
                Salinan publik ditampilkan ketika tersedia; untuk
                kebutuhan administrasi kerja sama, hubungi tim kami.
            </p>

            <div class="mt-9 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($documents as $document)
                    <article
                        class="flex flex-col overflow-hidden rounded-3xl border border-[#16232A]/10 bg-white"
                        data-reveal
                    >
                        @if ($document['image'])
                            <a
                                href="{{ $document['image'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="block bg-[#E4EEF0] p-5"
                                aria-label="Buka gambar {{ $document['name'] }} pada tab baru"
                            >
                                <img
                                    src="{{ $document['image'] }}"
                                    alt="Salinan publik {{ $document['name'] }}"
                                    class="h-64 w-full object-contain"
                                    loading="lazy"
                                >
                            </a>
                        @else
                            <div class="grid h-72 place-items-center bg-[#E4EEF0]/70 p-7">
                                <div class="w-full rounded-xl border border-[#075056]/15 bg-white p-6 text-center shadow-sm">
                                    <svg
                                        class="mx-auto size-12 text-[#075056]"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.3"
                                        aria-hidden="true"
                                    >
                                        <path d="M6 3h8l4 4v14H6V3ZM14 3v5h4M9 12h6M9 16h6"/>
                                    </svg>

                                    <p class="mt-5 text-xs font-semibold text-[#075056]">
                                        {{ $document['type'] }}
                                    </p>

                                    <p class="mt-2 text-xs text-slate-500">
                                        Pratinjau belum tersedia
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#FF5B04]">
                                {{ $document['type'] }}
                            </p>

                            <h3 class="mt-3 text-lg font-semibold">
                                {{ $document['name'] }}
                            </h3>

                            <p class="mt-3 flex-1 text-sm leading-relaxed text-[#16232A]/65">
                                {{ $document['description'] }}
                            </p>

                            @if ($document['pdf'])
                                <a
                                    href="{{ $document['pdf'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#075056] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#16232A]"
                                >
                                    Lihat PDF
                                    <span class="sr-only">pada tab baru</span>
                                </a>
                            @else
                                <p class="mt-6 text-xs text-slate-500">
                                    Salinan publik belum tersedia.
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- KONTAK --}}
        <section class="mx-auto mt-16 max-w-7xl px-5 md:px-10" data-reveal>
            <div class="grid items-center gap-8 rounded-3xl bg-[#16232A] p-8 text-white md:p-12 lg:grid-cols-2">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-[#FF5B04]">
                        Administrasi kerja sama
                    </p>

                    <h2 class="mt-4 text-3xl font-semibold">
                        Butuh informasi legalitas perusahaan?
                    </h2>

                    <p class="mt-4 leading-relaxed text-white/70">
                        Sampaikan kebutuhan dokumen kepada tim Phalamas
                        melalui kontak resmi perusahaan.
                    </p>
                </div>

                <div class="lg:text-right">
                    <a
                        href="https://wa.me/6285312230433"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex rounded-full bg-[#FF5B04] px-7 py-4 font-semibold text-white transition hover:bg-white hover:text-[#075056]"
                    >
                        Hubungi tim Phalamas
                    </a>

                    <p class="mt-3 text-sm text-white/65">
                        0853 1223 0433
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection
