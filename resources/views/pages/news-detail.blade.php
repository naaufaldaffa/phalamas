@extends('layouts.app')

@section('title', $article->name)

@section('content')
    <article class="bg-white pb-20 pt-32 text-[#16232A]">
        <div class="mx-auto max-w-4xl px-5 md:px-10">
            <a
                href="{{ route('company.news') }}"
                class="text-sm font-semibold text-[#075056]"
            >
                ← Kembali ke berita
            </a>

            <p class="mt-10 text-sm font-semibold uppercase tracking-wider text-[#FF5B04]">
                {{ $article->category?->name ?? 'Tanpa kategori' }}
            </p>

            <h1 class="mt-4 wrap-break-word text-4xl font-semibold leading-tight tracking-tight md:text-6xl" data-reveal="hero">
                {{ $article->name }}
            </h1>

            @if ($article->created_at)
                <time
                    datetime="{{ $article->created_at->toIso8601String() }}"
                    class="mt-5 block text-sm text-slate-500"
                >
                    {{ $article->created_at->locale('id')->translatedFormat('d F Y') }}
                </time>
            @endif

            @if ($article->thumbnail)
                <img
                    src="{{ asset('storage/' . $article->thumbnail) }}"
                    alt="{{ $article->name }}"
                    class="mt-10 max-h-150 w-full rounded-3xl object-cover"
                    data-reveal="image"
                >
            @endif

            {{-- Konten dirender melalui RichContentRenderer di controller. --}}
            <div class="mt-10 wrap-break-word text-base leading-8 text-[#16232A]/85 [&_p]:my-5 [&_h2]:mb-4 [&_h2]:mt-10 [&_h2]:text-3xl [&_h2]:font-semibold [&_h3]:mb-3 [&_h3]:mt-8 [&_h3]:text-2xl [&_h3]:font-semibold [&_a]:text-[#075056] [&_a]:underline [&_a]:break-words [&_ul]:my-5 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:my-5 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:my-2 [&_img]:my-8 [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-2xl [&_blockquote]:my-6 [&_blockquote]:border-l-4 [&_blockquote]:border-[#FF5B04] [&_blockquote]:pl-5 [&_blockquote]:italic [&_table]:block [&_table]:max-w-full [&_table]:overflow-x-auto [&_td]:border [&_td]:border-slate-200 [&_td]:p-3 [&_th]:border [&_th]:border-slate-200 [&_th]:p-3">
                {{ $content }}
            </div>
        </div>
    </article>
@endsection

