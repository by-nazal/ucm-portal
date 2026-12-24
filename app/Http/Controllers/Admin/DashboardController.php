<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'newsCount' => News::query()->count(),
            'webinarCount' => Webinar::query()->count(),
            'registrationCount' => WebinarRegistration::query()->count(),
            'recentRegistrations' => WebinarRegistration::query()
                ->with('webinar')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }

    public function registrations(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $webinarId = $request->query('webinar');
        $selectedWebinar = is_numeric($webinarId) ? (int) $webinarId : null;

        $registrations = WebinarRegistration::query()
            ->with('webinar')
            ->when($q !== '', function ($builder) use ($q): void {
                $builder->where(function ($search) use ($q): void {
                    $search->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('institution', 'like', "%{$q}%");
                });
            })
            ->when($selectedWebinar !== null, fn ($builder) => $builder->where('webinar_id', $selectedWebinar))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.registrations', [
            'registrations' => $registrations,
            'webinars' => Webinar::query()->orderBy('date')->get(['id', 'title']),
            'q' => $q,
            'selectedWebinar' => $selectedWebinar,
            'totalRegistrations' => WebinarRegistration::query()->count(),
        ]);
    }
}
