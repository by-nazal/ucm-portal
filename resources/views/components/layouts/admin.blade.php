<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Panel admin Fakultas Kedokteran Universitas Cakra Medika.' }}">
    <title>{{ isset($title) ? $title . ' — Admin FK UCM' : 'Panel Admin — FK Universitas Cakra Medika' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Red+Hat+Text:wght@600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F6F9] text-light-on-surface font-body antialiased">
    <div class="flex min-h-screen w-full" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 sticky top-0 h-screen bg-light-primary text-light-on-primary border-r border-warm-gold/30">
            <x-admin-sidebar />
        </aside>

        <div x-show="sidebarOpen" x-cloak x-transition.opacity.duration.150ms class="fixed inset-0 z-50 lg:hidden">
            <div @click="sidebarOpen = false" class="absolute inset-0 bg-light-primary/60 backdrop-blur-[2px]" aria-hidden="true"></div>
            <aside class="relative w-64 h-full shadow-2xl">
                <x-admin-sidebar />
            </aside>
        </div>

        <div class="flex-1 min-w-0 w-full flex flex-col">
            <div class="lg:hidden sticky top-0 z-30 flex items-center gap-3 bg-light-primary text-light-on-primary border-b border-warm-gold/40 px-4 py-3">
                <button type="button" @click="sidebarOpen = !sidebarOpen" :aria-expanded="sidebarOpen.toString()" aria-label="Buka menu admin"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-light-primary-container text-light-on-primary border border-warm-gold/50">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="sidebarOpen ? 'close' : 'menu'">menu</span>
                </button>
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-7 h-7 rounded bg-warm-gold text-on-warm-gold flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">medical_services</span>
                    </div>
                    <span class="font-headline text-title-sm text-warm-gold truncate">Panel Admin FK UCM</span>
                </div>
            </div>

            <main class="flex-1 min-w-0 w-full px-6 lg:px-8 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
