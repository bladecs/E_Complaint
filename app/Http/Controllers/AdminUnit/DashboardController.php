<?php

namespace App\Http\Controllers\AdminUnit;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ServiceUnit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $baseQuery = Complaint::query();

        return view('admin-unit.dashboard', [
            'stats' => [
                'incoming_complaints' => (clone $baseQuery)->whereIn('status', ['submitted', 'routed'])->count(),
                'in_progress_complaints' => (clone $baseQuery)->whereIn('status', ['in_progress', 'waiting_response', 'escalated'])->count(),
                'resolved_complaints' => (clone $baseQuery)->whereIn('status', ['resolved', 'closed'])->count(),
                'overdue_complaints' => (clone $baseQuery)
                    ->whereNotIn('status', ['resolved', 'closed', 'rejected'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now())
                    ->count(),
            ],
            'serviceUnits' => ServiceUnit::query()->where('is_active', true)->orderBy('name')->get(),
            'recentComplaints' => Complaint::query()
                ->with(['reporter', 'category', 'serviceUnit'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
