@props(['article'])

@php
    $articleUrl = route('company.news.show', ['article' => $article->slug]);
    $excerpt = \Illuminate\Support\Str::squish(html_entity_decode(
        strip_tags(str_replace('</p>', ' ', (string) $article->content)),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8',
    ));
@endphp

<article {{ $attributes->class('group flex h-full min-w-0 flex-col overflow-hidden rounded-3xl border border-[#075056]/10 bg-white transition-shadow duration-300 hover:shadow-lg hover:shadow-[#16232A]/5') }}>
    <a
        href="{{ $articleUrl }}"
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
                href="{{ $articleUrl }}"
                class="transition hover:text-[#075056] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04]"
            >
                {{ $article->name }}
            </a>
        </h3>

        <p class="mt-3 mb-6 line-clamp-3 min-h-18 text-sm leading-6 text-slate-600 wrap-break-word">
            {{ \Illuminate\Support\Str::limit($excerpt, 180) }}
        </p>

        <a
            href="{{ $articleUrl }}"
            class="mt-auto flex min-h-11 items-center justify-between gap-3 border-t border-[#075056]/10 pt-4 text-sm font-semibold text-[#075056] transition hover:text-[#FF5B04] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF5B04]"
        >
            Baca selengkapnya
            <span class="sr-only">tentang {{ $article->name }}</span>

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
