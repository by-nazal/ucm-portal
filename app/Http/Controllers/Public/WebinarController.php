<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\WebinarRegistrationRequest;
use App\Models\Webinar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebinarController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $q = trim((string) $request->query('q', ''));

        $webinars = Webinar::query()
            ->when(in_array($status, ['dibuka', 'penuh', 'selesai'], true), fn ($builder) => $builder->where('status', $status))
            ->when($q !== '', function ($builder) use ($q): void {
                $builder->where(function ($search) use ($q): void {
                    $search->where('title', 'like', "%{$q}%")
                        ->orWhere('speaker', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->orderBy('date')
            ->get();

        $counts = [
            'semua' => Webinar::query()->count(),
            'dibuka' => Webinar::query()->where('status', 'dibuka')->count(),
            'penuh' => Webinar::query()->where('status', 'penuh')->count(),
            'selesai' => Webinar::query()->where('status', 'selesai')->count(),
        ];

        return view('webinars.index', [
            'webinars' => $webinars,
            'counts' => $counts,
            'activeStatus' => in_array($status, ['semua', 'dibuka', 'penuh', 'selesai'], true) ? $status : 'semua',
            'q' => $q,
        ]);
    }

    public function show(string $slug): View
    {
        $webinar = Webinar::query()->where('slug', $slug)->firstOrFail();

        return view('webinars.show', [
            'webinar' => $webinar,
        ]);
    }

    public function register(WebinarRegistrationRequest $request, string $slug): RedirectResponse
    {
        $webinar = Webinar::query()->where('slug', $slug)->firstOrFail();

        if ($webinar->status === 'selesai') {
            return back()->with('registration_error', 'Pendaftaran telah ditutup karena webinar sudah selesai.');
        }

        $error = null;

        DB::transaction(function () use (&$error, $request, $webinar): void {
            $fresh = Webinar::query()->whereKey($webinar->getKey())->lockForUpdate()->firstOrFail();

            if ($fresh->registered_count >= $fresh->quota) {
                if ($fresh->status !== 'penuh') {
                    $fresh->update(['status' => 'penuh']);
                }
                $error = 'Maaf, kuota peserta webinar ini sudah penuh.';

                return;
            }

            $fresh->registrations()->create($request->only(['name', 'email', 'phone', 'institution']));
            $fresh->increment('registered_count');

            if ($fresh->registered_count >= $fresh->quota) {
                $fresh->update(['status' => 'penuh']);
            }
        });

        if ($error !== null) {
            return back()->with('registration_error', $error);
        }

        return back()->with('registration_success', 'Pendaftaran berhasil dicatat. Silakan periksa email Anda untuk informasi selanjutnya.');
    }
}
