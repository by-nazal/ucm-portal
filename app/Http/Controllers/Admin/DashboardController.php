<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Contracts\View\View;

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
}
