<x-layouts.app title="Login Admin" metaDescription="Login panel admin Fakultas Kedokteran Universitas Cakra Medika.">

    <section class="py-12 md:py-20 bg-light-surface-container-low min-h-[70vh] flex items-center">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 w-full">
            <div class="max-w-md mx-auto bg-light-surface border border-light-outline-variant rounded-md p-6 md:p-8 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <div class="w-12 h-12 rounded bg-light-primary text-warm-gold flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Panel Admin FK UCM</span>
                    <h1 class="font-headline text-headline-md text-light-primary">Login Admin</h1>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Masuk untuk mengelola konten portal Fakultas Kedokteran Universitas Cakra Medika.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="p-3.5 rounded bg-light-error-container text-light-on-error-container font-body text-body-sm">
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="p-3.5 rounded bg-success-container text-on-success-container font-body text-body-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@ucm.ac.id"
                               class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Password</span>
                        <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                               class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>

                    <label class="flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                        <input type="checkbox" name="remember" class="accent-light-primary">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                        <span>Masuk</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    </button>
                </form>

                <p class="font-body text-body-sm text-light-on-surface-variant pt-3 border-t border-light-outline-variant">
                    Akun praktikum: <span class="font-mono text-light-on-surface">admin@ucm.ac.id</span> / <span class="font-mono text-light-on-surface">password</span>
                </p>
            </div>
        </div>
    </section>

</x-layouts.app>
