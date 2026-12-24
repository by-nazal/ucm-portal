@php
    $menu = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Kelola Berita', 'icon' => 'edit_note', 'url' => route('admin.berita.index'), 'active' => request()->routeIs('admin.berita.*')],
        ['label' => 'Berita', 'icon' => 'article', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
        ['label' => 'Webinar', 'icon' => 'calendar_month', 'url' => route('webinars.index'), 'active' => request()->routeIs('webinars.*')],
        ['label' => 'Peserta', 'icon' => 'groups', 'url' => route('admin.registrations'), 'active' => request()->routeIs('admin.registrations')],
    ];
@endphp

<div class="flex flex-col h-full bg-light-primary text-light-on-primary">
    <div class="px-5 py-6 flex items-center gap-3 border-b border-warm-gold/25">
        <div class="w-10 h-10 rounded-md bg-warm-gold text-on-warm-gold flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medical_services</span>
        </div>
        <div class="flex flex-col min-w-0">
            <span class="font-headline text-title-sm text-light-on-primary leading-tight">FK Universitas</span>
            <span class="font-headline text-title-sm text-warm-gold leading-tight">Cakra Medika</span>
        </div>
    </div>

    <nav aria-label="Navigasi admin" class="flex-1 px-3 py-6 flex flex-col gap-1.5 overflow-y-auto">
        <span class="px-3 pb-2 font-label text-label-sm uppercase tracking-wider text-light-on-primary/50">Menu Utama</span>
        @foreach ($menu as $item)
            <a href="{{ $item['url'] }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3 py-2.5 rounded-md border-l-2 font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-light-primary-container text-warm-gold border-warm-gold' : 'text-light-on-primary/80 border-transparent hover:bg-light-primary-container hover:text-light-on-primary' }}"
               @if ($item['active']) aria-current="page" @endif>
                <span class="material-symbols-outlined text-title-md {{ $item['active'] ? 'text-warm-gold' : 'text-light-on-primary/60' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="px-3 py-4 border-t border-warm-gold/25 flex flex-col gap-1.5">
        <a href="{{ route('home') }}" @click="sidebarOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-md border-l-2 border-transparent font-label text-label-lg text-light-on-primary/80 hover:bg-light-primary-container hover:text-warm-gold transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
            <span>Lihat Portal</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-md border-l-2 border-transparent text-left font-label text-label-lg text-light-on-primary/80 hover:bg-light-primary-container hover:text-warm-gold transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
