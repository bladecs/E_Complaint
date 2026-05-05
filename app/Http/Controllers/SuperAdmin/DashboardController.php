<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ServiceUnit;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('super-admin.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'service_units' => ServiceUnit::query()->count(),
                'complaint_categories' => ComplaintCategory::query()->count(),
                'complaints' => Complaint::query()->count(),
            ],
            'recentComplaints' => Complaint::query()
                ->with(['reporter', 'category', 'serviceUnit'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
