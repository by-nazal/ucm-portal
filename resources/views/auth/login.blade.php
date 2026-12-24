<x-layouts.app title="Login Admin" metaDescription="Login panel admin Fakultas Kedokteran Universitas Cakra Medika.">

    <section class="relative min-h-[78vh] flex items-center justify-center overflow-hidden bg-[#EDF2F7] py-12 md:py-16 px-4 md:px-8">
        <div aria-hidden="true" class="pointer-events-none absolute -top-32 -left-24 w-80 h-80 rounded-full bg-light-primary/5 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -right-24 w-80 h-80 rounded-full bg-warm-gold/20 blur-3xl"></div>

        <div class="relative w-full max-w-md bg-light-surface rounded-lg border border-light-outline-variant/70 shadow-[0_20px_50px_-20px_rgba(15,23,42,0.28)] overflow-hidden">
            <div aria-hidden="true" class="h-1.5 bg-linear-to-r from-warm-gold via-[#E5CD98] to-warm-gold"></div>

            <div class="p-7 md:p-9 flex flex-col gap-6">
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-12 h-12 rounded-md bg-warm-gold text-on-warm-gold flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medical_services</span>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-primary font-label text-label-sm uppercase tracking-wider">
                        Panel Admin FK UCM
                    </span>
                    <h1 class="font-headline text-headline-md text-light-primary">Login Admin</h1>
                    <p class="font-body text-body-sm text-light-on-surface-variant max-w-xs text-pretty">
                        Masuk untuk mengelola konten portal Fakultas Kedokteran Universitas Cakra Medika.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="p-3.5 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-sm">
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="p-3.5 rounded-md bg-success-container text-on-success-container font-body text-body-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Email</span>
                        <div class="relative flex items-center w-full">
                            <span class="material-symbols-outlined absolute left-3.5 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">mail</span>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@ucm.ac.id"
                                   class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 pl-10 pr-3.5 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
                        </div>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Password</span>
                        <div class="relative flex items-center w-full">
                            <span class="material-symbols-outlined absolute left-3.5 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">lock</span>
                            <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                                   class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 pl-10 pr-3.5 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
                        </div>
                    </label>

                    <label class="flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-light-primary">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 mt-1 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container hover:text-warm-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-colors duration-state-change">
                        <span>Masuk</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <div class="rounded-md bg-light-surface-container-low border border-light-outline-variant/70 px-4 py-3 text-center">
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Akun praktikum: <span class="font-mono text-light-on-surface">admin@ucm.ac.id</span> / <span class="font-mono text-light-on-surface">password</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.app>
