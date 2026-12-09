@extends('layouts.app')

@section('title', 'News')

@section('content')
    <section class="bg-[#E4EEF0]/40 px-5 pb-20 pt-32 text-[#16232A] sm:px-6 lg:px-10 lg:pb-28 lg:pt-40">
        <div class="mx-auto w-full max-w-7xl">

            {{-- JUDUL HALAMAN --}}
            <header class="mb-8 flex flex-col gap-5 lg:mb-10 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-[#075056]">
                        Phalamas Journal
                    </p>

                    <h1 class="text-4xl font-semibold tracking-tight sm:text-5xl lg:text-6xl">
                        Berita &amp; wawasan<span class="text-[#FF5B04]">.</span>
                    </h1>
                </div>

                <p class="max-w-md text-sm leading-7 text-slate-600">
                    Kabar terbaru dan wawasan seputar logistik, kegiatan pelabuhan,
                    serta layanan Phalamas Wiramusti.
                </p>
            </header>

            {{-- SLIDER BERITA --}}
            @if ($featured->isNotEmpty())
                <section
                    class="relative overflow-hidden rounded-3xl bg-[#16232A]"
                    data-news-carousel
                    aria-roledescription="carousel"
                    aria-label="Sorotan berita"
                >
                    @foreach ($featured as $article)
                        <article
                            class="relative min-h-110 sm:min-h-120 {{ $loop->first ? '' : 'hidden' }}"
                            data-news-slide
                            aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                            @if (!$loop->first) hidden @endif
                        >
                            @if ($article->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $article->thumbnail) }}"
                                    alt="{{ $article->name }}"
                                    class="absolute inset-0 h-full w-full object-cover"
                                    @if (!$loop->first) loading="lazy" @endif
                                >
                            @endif

                            <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#16232A] via-[#16232A]/55 to-[#16232A]/10"></div>

                            <div class="absolute inset-x-6 bottom-24 text-white sm:right-40 sm:bottom-10 sm:left-10">
                                <span class="inline-block max-w-full truncate rounded-full bg-[#FF5B04] px-4 py-1.5 text-xs font-semibold">
                                    {{ $article->category?->name ?? 'Tanpa kategori' }}
                                </span>

                                <h2 class="mt-4 line-clamp-3 max-w-3xl text-2xl font-semibold leading-snug tracking-tight wrap-break-word sm:text-3xl lg:text-4xl">
                                    {{ $article->name }}
                                </h2>

                                <a
                                    href="{{ route('company.news.show', ['article' => $article->slug]) }}"
                                    class="mt-5 inline-flex min-h-11 items-center gap-3 text-sm font-semibold underline decoration-white/40 underline-offset-8 transition hover:decoration-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                                >
                                    Baca selengkapnya

                                    <svg
                                        class="size-4 shrink-0"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M7 17 17 7M7 7h10v10"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach

                    @if ($featured->count() > 1)
    <div class="absolute right-6 bottom-6 flex items-center gap-2 text-white sm:right-8 sm:bottom-8">
        <output
            class="mr-2 text-xs tabular-nums"
            data-slide-status
            aria-live="polite"
            aria-atomic="true"
        >
            1 dari {{ $featured->count() }}
        </output>

        <button
            type="button"
            data-carousel-toggle
            aria-label="Jeda pergantian berita otomatis"
            class="min-h-11 rounded-full border border-white/40 px-3 text-xs font-semibold transition hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
        >
            Jeda
        </button>

        <button
            type="button"
            data-slide-prev
            aria-label="Berita sebelumnya"
            class="grid size-11 place-items-center rounded-full border border-white/40 bg-[#16232A]/40 transition hover:bg-[#075056] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
        >
            <span aria-hidden="true">←</span>
        </button>

        <button
            type="button"
            data-slide-next
            aria-label="Berita berikutnya"
            class="grid size-11 place-items-center rounded-full bg-white text-[#075056] transition hover:bg-[#E4EEF0] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
        >
            <span aria-hidden="true">→</span>
        </button>
    </div>
@endif
                </section>
            @endif

            {{-- KATEGORI DAN PENCARIAN --}}
            <div class="my-8 flex flex-col gap-5 rounded-2xl border border-[#075056]/10 bg-white p-4 sm:p-5 xl:flex-row xl:items-start xl:justify-between">
                <nav
                    class="flex min-w-0 flex-1 flex-wrap gap-2"
                    aria-label="Kategori berita"
                >
                    <a
                        href="{{ route('company.news', ['q' => $q]) }}"
                        class="inline-flex min-h-11 items-center rounded-full border px-5 py-2.5 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04] {{ $selectedCategory === '' ? 'border-[#075056] bg-[#075056] text-white' : 'border-[#075056]/15 bg-white text-[#075056] hover:bg-[#E4EEF0]' }}"
                        @if ($selectedCategory === '') aria-current="page" @endif
                    >
                        Semua
                    </a>

                    @foreach ($categories as $category)
                        <a
                            href="{{ route('company.news', ['category' => $category->slug, 'q' => $q]) }}"
                            class="inline-flex min-h-11 max-w-full items-center rounded-full border px-5 py-2.5 text-sm font-semibold wrap-break-word transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04] {{ $selectedCategory === $category->slug ? 'border-[#075056] bg-[#075056] text-white' : 'border-[#075056]/15 bg-white text-[#075056] hover:bg-[#E4EEF0]' }}"
                            @if ($selectedCategory === $category->slug) aria-current="page" @endif
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>

                <form
                    action="{{ route('company.news') }}"
                    method="GET"
                    class="w-full shrink-0 xl:w-80"
                >
                    <label for="news-search" class="sr-only">
                        Cari berita
                    </label>

                    @if ($selectedCategory !== '')
                        <input
                            type="hidden"
                            name="category"
                            value="{{ $selectedCategory }}"
                        >
                    @endif

                    <div class="flex gap-2">
                        <input
                            id="news-search"
                            name="q"
                            type="search"
                            value="{{ $q }}"
                            maxlength="100"
                            placeholder="Cari berita…"
                            class="min-w-0 flex-1 rounded-full border border-[#075056]/20 bg-[#E4EEF0]/30 px-4 py-3 text-sm outline-none focus:border-[#075056] focus:ring-2 focus:ring-[#075056]/15"
                        >

                        <button
                            type="submit"
                            class="min-h-11 rounded-full bg-[#075056] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#16232A] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04]"
                        >
                            Cari
                        </button>
                    </div>

                    @error('q')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </form>
            </div>

            {{-- JUDUL KATALOG --}}
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#075056]">
                        Update terbaru
                    </p>

                    <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">
                        Kabar dari Phalamas
                    </h2>
                </div>

                <p class="text-sm text-slate-500">
                    {{ $articles->total() }} berita
                </p>
            </div>

            {{-- KATALOG BERITA --}}
            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($articles as $article)
                    @php
                        $excerpt = \Illuminate\Support\Str::squish(html_entity_decode(
                            strip_tags(str_replace('</p>', ' ', (string) $article->content)),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8',
                        ));
                    @endphp

                    {{-- Satu article membungkus gambar dan seluruh teks berita. --}}
                    <article class="group flex h-full min-w-0 flex-col overflow-hidden rounded-3xl border border-[#075056]/10 bg-white transition-shadow duration-300 hover:shadow-lg hover:shadow-[#16232A]/5">

                        {{-- GAMBAR KARTU --}}
                        <a
                            href="{{ route('company.news.show', ['article' => $article->slug]) }}"
                            class="block aspect-video shrink-0 overflow-hidden bg-[#E4EEF0] focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-[#FF5B04]"
                        >
                            @if ($article->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $article->thumbnail) }}"
                                    alt="{{ $article->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-105"
                                >
                            @else
                                <div class="grid h-full place-items-center p-6 text-center text-sm font-semibold text-[#075056]">
                                    {{ $article->name }}
                                </div>
                            @endif
                        </a>

                        {{-- ISI KARTU --}}
                        <div class="flex min-w-0 flex-1 flex-col p-5 sm:p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="max-w-full rounded-full bg-[#075056]/8 px-3 py-1 text-xs font-semibold text-[#075056] wrap-break-word">
                                    {{ $article->category?->name ?? 'Tanpa kategori' }}
                                </span>

                                @if ($article->created_at)
                                    <time
                                        datetime="{{ $article->created_at->toIso8601String() }}"
                                        class="text-xs text-slate-500"
                                    >
                                        {{ $article->created_at->locale('id')->translatedFormat('d M Y') }}
                                    </time>
                                @endif
                            </div>

                            <h3 class="mt-4 line-clamp-2 min-h-14 text-lg font-semibold leading-7 wrap-break-word">
                                <a
                                    href="{{ route('company.news.show', ['article' => $article->slug]) }}"
                                    class="transition hover:text-[#075056] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04]"
                                >
                                    {{ $article->name }}
                                </a>
                            </h3>

                            <p class="mt-3 mb-6 line-clamp-3 min-h-18 text-sm leading-6 text-slate-600 wrap-break-word">
                                {{ \Illuminate\Support\Str::limit($excerpt, 180) }}
                            </p>

                            <a
                                href="{{ route('company.news.show', ['article' => $article->slug]) }}"
                                class="mt-auto flex min-h-11 items-center justify-between gap-3 border-t border-[#075056]/10 pt-4 text-sm font-semibold text-[#075056] transition hover:text-[#FF5B04] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04]"
                            >
                                Baca selengkapnya

                                <svg
                                    class="size-4 shrink-0"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M7 17 17 7M7 7h10v10"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-[#075056]/25 bg-white px-6 py-16 text-center md:col-span-2 xl:col-span-3">
                        <h3 class="text-xl font-semibold">
                            Belum ada berita yang sesuai.
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-600">
                            Coba kata kunci atau kategori lain untuk menemukan
                            berita yang kamu cari.
                        </p>

                        <a
                            href="{{ route('company.news') }}"
                            class="mt-6 inline-flex min-h-11 items-center rounded-full bg-[#075056] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#16232A]"
                        >
                            Tampilkan semua berita
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            @if ($articles->hasPages())
                <div class="mt-10 border-t border-[#075056]/10 pt-6">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
