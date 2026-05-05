<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\UpdateComplaintCategoryRequest;
use App\Models\ComplaintCategory;
use App\Models\ServiceUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ComplaintCategoryController extends Controller
{
    public function index(): View
    {
        return view('master-data.complaint-categories.index', [
            'categories' => ComplaintCategory::query()
                ->with('serviceUnit')
                ->orderBy('name')
                ->paginate(12),
        ]);
    }

    public function edit(ComplaintCategory $complaintCategory): View
    {
        return view('master-data.complaint-categories.edit', [
            'category' => $complaintCategory->load('serviceUnit'),
            'serviceUnits' => ServiceUnit::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateComplaintCategoryRequest $request, ComplaintCategory $complaintCategory): RedirectResponse
    {
        $validated = $request->validated();

        $complaintCategory->update([
            'service_unit_id' => $validated['service_unit_id'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
            'sla_hours' => $validated['sla_hours'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('master.complaint-categories.index')
            ->with('status', 'Kategori keluhan berhasil diperbarui.');
    }
}
