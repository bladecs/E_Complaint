<?php

namespace App\Http\Controllers\Pelapor;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $userId = $request->user()->id;
        $baseQuery = Complaint::query()->where('reported_by', $userId);

        return view('pelapor.dashboard', [
            'stats' => [
                'total_complaints' => (clone $baseQuery)->count(),
                'open_complaints' => (clone $baseQuery)->whereIn('status', ['submitted', 'routed', 'in_progress', 'waiting_response', 'escalated'])->count(),
                'resolved_complaints' => (clone $baseQuery)->whereIn('status', ['resolved', 'closed'])->count(),
                'category_count' => ComplaintCategory::query()->where('is_active', true)->count(),
            ],
            'recentComplaints' => Complaint::query()
                ->with(['category', 'serviceUnit'])
                ->where('reported_by', $userId)
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
