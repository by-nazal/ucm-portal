<x-layouts.admin title="Daftar Peserta Webinar" metaDescription="Daftar seluruh peserta webinar FK Universitas Cakra Medika.">

    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-light-outline-variant/70">
        <div class="flex flex-col gap-1.5">
            <span class="self-start inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-warning font-label text-label-sm uppercase tracking-wider">
                Panel Admin FK UCM
            </span>
            <h1 class="font-headline text-headline-md text-light-on-surface text-balance">Daftar Peserta Webinar</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan seluruh {{ $totalRegistrations }} peserta terdaftar pada agenda webinar fakultas.
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-light-surface border border-light-outline-variant/80 text-light-primary font-label text-label-lg shadow-xs hover:border-warm-gold hover:text-warm-gold transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </header>

    <div class="flex flex-col gap-6">
        <form action="{{ route('admin.registrations') }}" method="GET"
              class="rounded-xl bg-light-surface border border-light-outline-variant/50 p-5 md:p-6 shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)] flex flex-col lg:flex-row lg:items-end gap-4">
            <label class="flex flex-col gap-1.5 flex-1 min-w-0">
                <span class="font-label text-label-md text-light-on-surface">Cari peserta</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, email, atau instansi..."
                       class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
            </label>

            <label class="flex flex-col gap-1.5 w-full lg:w-80 shrink-0">
                <span class="font-label text-label-md text-light-on-surface">Filter webinar</span>
                <select name="webinar"
                        class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
                    <option value="">Semua Webinar</option>
                    @foreach ($webinars as $webinar)
                        <option value="{{ $webinar->id }}" @selected($selectedWebinar === $webinar->id)>{{ $webinar->title }}</option>
                    @endforeach
                </select>
            </label>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                    Terapkan
                </button>
                @if ($q !== '' || $selectedWebinar !== null)
                    <a href="{{ route('admin.registrations') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-md border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Data Pendaftar</span>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Seluruh Peserta Terdaftar</h2>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface border border-light-outline-variant/70 font-label text-label-sm text-light-on-surface-variant tabular-nums">
                @if ($registrations->total() > 0)
                    Menampilkan {{ $registrations->firstItem() }}–{{ $registrations->lastItem() }} dari {{ $registrations->total() }} peserta
                @else
                    0 peserta ditemukan
                @endif
            </span>
        </div>

        <div class="overflow-x-auto rounded-xl border border-light-outline-variant/80 bg-light-surface shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)]">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-light-primary text-light-on-primary">
                    <tr class="font-label text-label-md uppercase tracking-wider">
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">No. HP</th>
                        <th class="px-5 py-3.5 w-2/5">Webinar</th>
                        <th class="px-5 py-3.5">Instansi</th>
                        <th class="px-5 py-3.5">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant/70">
                    @forelse ($registrations as $registration)
                        <tr class="font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low/80 transition-colors duration-state-change">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center font-label text-label-sm shrink-0" aria-hidden="true">
                                        {{ Str::upper(Str::substr($registration->name, 0, 1)) }}
                                    </span>
                                    <span class="font-semibold text-light-on-surface whitespace-nowrap">{{ $registration->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">{{ $registration->email }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap tabular-nums">{{ $registration->phone }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block max-w-sm px-3 py-1.5 rounded-md bg-light-tertiary-container text-light-tertiary font-label text-label-sm whitespace-normal text-left leading-snug">
                                    {{ $registration->webinar?->title }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">{{ $registration->institution }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap tabular-nums">{{ $registration->created_at?->locale('id')->translatedFormat('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">
                                <p class="font-headline text-title-md text-light-on-surface">Peserta tidak ditemukan</p>
                                <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Coba ubah kata kunci atau filter webinar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="pt-2">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
