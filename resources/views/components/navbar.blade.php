@php
    $menus = [
        'company.home' => 'Home',
        'company.about' => 'About Us',
        'company.services' => 'Services',
        'company.news' => 'News',
        'company.legal' => 'Legal',
    ];
@endphp

<header
    id="company-header"
    class="fixed inset-x-4 top-4 z-50 rounded-[30px] bg-black text-white shadow-xl shadow-black/20"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-5 py-4 md:px-8">
        <a
            href="{{ route('company.home') }}"
            class="flex items-center gap-3 rounded-xl text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
            aria-label="Phalamas Wiramusti, beranda"
        >
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#E4EEF0] text-[#075056]">
                <svg viewBox="0 0 32 32" class="size-7" fill="none" aria-hidden="true">
                    <path d="M6 16h20l-4 7H10l-4-7Z" fill="currentColor"/>
                    <path d="M9 15v-4h6v4m2 0v-4h6v4m-8-6V5h5v4M6 26c2.2 0 2.2-1 4.4-1s2.2 1 4.4 1 2.2-1 4.4-1 2.2 1 4.4 1H26" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16.5 7h2" stroke="#FF5B04" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </span>

            <span>Phalamas Wiramusti</span>
        </a>

        <nav
            class="hidden items-center rounded-full border border-white/20 p-1 lg:flex"
            aria-label="Navigasi utama"
        >
        @foreach ($menus as $routeName => $label)
        <a
            href="{{ route($routeName) }}"
            class="block rounded-full px-4 py-2 text-xs transition hover:bg-white/10 hover:text-white {{ request()->routeIs($routeName) ? 'bg-white/10 text-white' : 'text-white/70' }}"
            @if (request()->routeIs($routeName)) aria-current="page" @endif
        >
            {{ $label }}
        </a>
        @endforeach
        </nav>

        <a
            href="{{ route('company.home') }}#contact"
            class="hidden min-h-12 items-center justify-center gap-5 rounded-full bg-[#E4EEF0] px-6 py-3 text-sm font-semibold text-[#075056] transition hover:bg-white motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none lg:inline-flex"
        >
            Get Connected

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

        <button
    id="menu-button"
    type="button"
    aria-controls="mobile-menu"
    aria-expanded="false"
    class="group grid size-11 shrink-0 place-items-center rounded-full border border-white/20 text-white transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white lg:hidden"
>
    <span class="sr-only">Menu</span>

    {{-- IKON HAMBURGER --}}
    <svg
        class="size-6 group-aria-expanded:hidden"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        aria-hidden="true"
        focusable="false"
    >
        <path d="M4 6h16M4 12h16M4 18h16" />
    </svg>

    {{-- IKON TUTUP --}}
    <svg
        class="hidden size-6 group-aria-expanded:block"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        aria-hidden="true"
        focusable="false"
    >
        <path d="m6 6 12 12M18 6 6 18" />
    </svg>
</button>
    </div>

    <nav
        id="mobile-menu"
        class="hidden space-y-1 gap-1 px-5 pb-5 lg:hidden"
        aria-label="Navigasi seluler"
        hidden
    >
        @foreach ($menus as $routeName => $label)
            <a
                href="{{ route($routeName) }}"
                class="block rounded-full px-4 py-2 text-xs transition hover:bg-white/10 hover:text-white {{ request()->routeIs($routeName) ? 'bg-white/10 text-white' : 'text-white/70' }}"
                @if (request()->routeIs($routeName)) aria-current="page" @endif
            >
                {{ $label }}
            </a>
        @endforeach

        <a
            href="{{ route('company.home') }}#contact"
            class="block rounded-full px-4 py-2 text-xs text-white/70 transition hover:bg-white/10 hover:text-white"
        >
            Get Connected
        </a>
    </nav>
</header>
