<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ServiceUnit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $total = Complaint::query()->count();
        $resolved = Complaint::query()->whereIn('status', ['resolved', 'closed'])->count();

        return view('manajemen.dashboard', [
            'stats' => [
                'total_complaints' => $total,
                'open_complaints' => Complaint::query()->whereIn('status', ['submitted', 'routed', 'in_progress', 'waiting_response', 'escalated'])->count(),
                'resolved_complaints' => $resolved,
                'resolution_rate' => $total > 0 ? round(($resolved / $total) * 100, 1) : 0,
                'overdue_complaints' => Complaint::query()
                    ->whereNotIn('status', ['resolved', 'closed', 'rejected'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now())
                    ->count(),
            ],
            'complaintsByUnit' => ServiceUnit::query()
                ->withCount('complaints')
                ->orderByDesc('complaints_count')
                ->get(),
            'complaintsByStatus' => Complaint::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'recentComplaints' => Complaint::query()
                ->with(['reporter', 'category', 'serviceUnit'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
