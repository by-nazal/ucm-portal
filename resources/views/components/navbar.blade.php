@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Program Studi', 'url' => route('home') . '#program-studi', 'active' => false],
        ['label' => 'Berita', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
        ['label' => 'Webinar', 'url' => route('webinars.index'), 'active' => request()->routeIs('webinars.*')],
        ['label' => 'Fasilitas', 'url' => route('home') . '#fasilitas', 'active' => false],
    ];
@endphp

<header class="sticky top-0 z-40 bg-light-primary text-light-on-primary border-b border-warm-gold" x-data="{ open: false }">
    <div class="max-w-[1280px] mx-auto px-4 md:px-8 h-16 md:h-20 flex items-center justify-between gap-4">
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

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded bg-light-primary-container text-light-on-primary border border-warm-gold font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span>Dashboard Admin</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-gutter-sm px-3.5 py-2 rounded border border-light-on-primary/50 text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded bg-light-primary-container text-light-on-primary border border-warm-gold font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span>Login Admin</span>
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

    <div x-show="open" x-cloak x-transition.origin.top.duration.150ms class="lg:hidden border-t border-warm-gold/40 bg-light-primary px-4 py-4">
        <nav aria-label="Navigasi seluler" class="flex flex-col gap-3">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}" @click="open = false"
                   class="font-label text-label-lg py-1.5 {{ $item['active'] ? 'text-warm-gold' : 'text-light-on-primary hover:text-warm-gold' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            @auth
                <a href="{{ route('admin.dashboard') }}" @click="open = false"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 mt-2 rounded bg-warm-gold text-on-warm-gold font-label text-label-lg">
                    Dashboard Admin
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border border-light-on-primary/50 text-light-on-primary font-label text-label-lg">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" @click="open = false"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 mt-2 rounded bg-warm-gold text-on-warm-gold font-label text-label-lg">
                    Login Admin
                </a>
            @endauth
        </nav>
    </div>
</header>
