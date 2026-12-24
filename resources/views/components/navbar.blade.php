@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Program Studi', 'url' => route('home') . '#program-studi', 'active' => false],
        ['label' => 'Berita', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
        ['label' => 'Webinar', 'url' => route('webinars.index'), 'active' => request()->routeIs('webinars.*')],
        ['label' => 'Fasilitas', 'url' => route('home') . '#fasilitas', 'active' => false],
    ];
@endphp

<header class="sticky top-0 z-40 bg-light-primary text-light-on-primary border-b border-warm-gold"
        x-data="{ open: false, profileOpen: false }"
        @keydown.escape.window="profileOpen = false">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 h-16 md:h-20 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold rounded">
            <div class="w-10 h-10 rounded bg-warm-gold text-on-warm-gold flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medical_services</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-light-on-primary leading-tight">Fakultas Kedokteran</span>
                <span class="font-body text-body-sm text-light-on-primary/80 leading-tight">Universitas Cakra Medika</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $item['active'] ? 'text-warm-gold border-b-2 border-warm-gold' : 'text-light-on-primary hover:text-warm-gold' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2.5 shrink-0">
            @auth
                <div class="relative hidden lg:block" @click.outside="profileOpen = false">
                    <button type="button"
                            @click="profileOpen = !profileOpen"
                            :aria-expanded="profileOpen.toString()"
                            aria-label="Buka menu profil admin"
                            class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full border border-warm-gold/60 bg-light-primary-container text-light-on-primary hover:border-warm-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-colors duration-state-change">
                        <span class="w-8 h-8 rounded-full bg-warm-gold text-on-warm-gold flex items-center justify-center font-label text-label-md">
                            {{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="font-label text-label-lg">Admin</span>
                    </button>

                    <div x-show="profileOpen" x-cloak x-transition.origin.top.right.duration.150ms
                         class="absolute right-0 mt-2 w-52 rounded-lg bg-light-surface text-light-on-surface border border-light-outline-variant/80 shadow-[0_14px_36px_-12px_rgba(15,23,42,0.28)] py-1.5 z-50">
                        <div class="px-4 py-2 border-b border-light-outline-variant/70">
                            <p class="font-headline text-title-sm text-light-on-surface truncate">{{ Auth::user()->name }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" @click="profileOpen = false"
                           class="block px-4 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full px-4 py-2.5 text-left font-label text-label-lg text-light-error hover:bg-light-surface-container-low transition-colors duration-state-change">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-warm-gold text-on-warm-gold font-label text-label-lg hover:bg-light-on-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-colors duration-state-change">
                    Login Admin
                </a>
            @endauth
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary-container text-light-on-primary border border-warm-gold hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.origin.top.duration.150ms class="lg:hidden border-t border-warm-gold/40 bg-light-primary px-6 lg:px-10 py-4">
        <nav aria-label="Navigasi seluler" class="flex flex-col gap-3">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}" @click="open = false"
                   class="font-label text-label-lg py-1.5 {{ $item['active'] ? 'text-warm-gold' : 'text-light-on-primary hover:text-warm-gold' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-3 mt-1 border-t border-warm-gold/30 flex flex-col gap-2">
                @auth
                    <a href="{{ route('admin.dashboard') }}" @click="open = false"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-warm-gold text-on-warm-gold font-label text-label-lg">
                        Dashboard Admin
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded border border-warm-gold/70 text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" @click="open = false"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-warm-gold text-on-warm-gold font-label text-label-lg">
                        Login Admin
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>
