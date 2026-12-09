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
            <div class="mx-auto max-w-3xl text-center" data-reveal="hero">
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
        <section id="dokumen-perusahaan" class="mx-auto mt-20 max-w-7xl scroll-mt-28 px-5 md:px-10">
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
                        data-reveal="card"
                        data-reveal-delay="{{ ($loop->index % 4) * 65 }}"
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
        <section class="mx-auto mt-16 max-w-7xl px-5 md:px-10" aria-labelledby="legal-contact-title" data-reveal>
            <div class="relative isolate overflow-hidden rounded-3xl bg-[#075056] px-6 py-10 text-white ring-1 ring-[#16232A]/5 sm:p-12 lg:px-16 lg:py-20">
                <div class="legal-contact-rings pointer-events-none absolute inset-y-0 right-0 -z-10 w-1/2 opacity-30 lg:opacity-100" aria-hidden="true"></div>

                <div class="max-w-lg lg:w-1/2">
                    <h2 id="legal-contact-title" class="text-3xl font-semibold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                        Butuh dokumen legalitas Phalamas?
                    </h2>

                    <p class="mt-4 max-w-md font-medium leading-relaxed text-white/85">
                        Hubungi tim kami untuk menanyakan dokumen perizinan
                        dan kelengkapan administrasi kerja sama.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a
                            href="https://wa.me/6285312230433?text={{ rawurlencode('Halo tim Phalamas, saya ingin menanyakan dokumen legalitas untuk kerja sama.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-12 items-center gap-3 rounded-full bg-[#E4EEF0] px-5 py-3 text-sm font-semibold text-[#075056] transition-colors hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Hubungi via WhatsApp
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </a>

                        <a
                            href="#dokumen-perusahaan"
                            class="inline-flex min-h-12 items-center gap-3 rounded-full border border-white/60 px-5 py-3 text-sm font-semibold text-white transition-colors hover:border-white hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            Lihat daftar dokumen
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 19V5m-6 6 6-6 6 6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
