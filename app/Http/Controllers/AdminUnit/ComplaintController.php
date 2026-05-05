<?php

namespace App\Http\Controllers\AdminUnit;

use App\Actions\Complaints\UpdateComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Complaint\EscalateComplaintRequest;
use App\Http\Requests\Complaint\StoreComplaintResponseRequest;
use App\Http\Requests\Complaint\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Models\ServiceUnit;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(
        protected UpdateComplaintStatus $updateComplaintStatus,
    ) {
    }

    public function index(Request $request): View
    {
        $selectedQuery = trim((string) $request->string('q'));
        $selectedStatus = trim((string) $request->string('status'));
        $selectedUnit = $request->integer('service_unit_id') ?: null;

        $complaints = Complaint::query()
            ->with(['reporter', 'category', 'serviceUnit'])
            ->when($selectedQuery !== '', function ($query) use ($selectedQuery) {
                $query->where(function ($subQuery) use ($selectedQuery) {
                    $subQuery
                        ->where('ticket_number', 'like', '%'.$selectedQuery.'%')
                        ->orWhere('title', 'like', '%'.$selectedQuery.'%')
                        ->orWhereHas('reporter', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$selectedQuery.'%'))
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', '%'.$selectedQuery.'%'));
                });
            })
            ->when($selectedStatus !== '', fn ($query) => $query->where('status', $selectedStatus))
            ->when($selectedUnit, fn ($query) => $query->where('service_unit_id', $selectedUnit))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin-unit.complaints.index', [
            'complaints' => $complaints,
            'serviceUnits' => ServiceUnit::query()->where('is_active', true)->orderBy('name')->get(),
            'selectedQuery' => $selectedQuery,
            'selectedStatus' => $selectedStatus,
            'selectedUnit' => $selectedUnit,
        ]);
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load([
            'reporter',
            'category.serviceUnit',
            'serviceUnit',
            'assignee',
            'attachments',
            'statusHistories.changer',
            'responses.responder',
            'escalations.fromUnit',
            'escalations.toUnit',
            'escalations.escalator',
        ]);

        return view('admin-unit.complaints.show', [
            'complaint' => $complaint,
            'serviceUnits' => ServiceUnit::query()->where('is_active', true)->orderBy('name')->get(),
            'adminUsers' => User::query()
                ->whereHas('role', fn ($query) => $query->whereIn('code', ['admin_unit', 'super_admin', 'manajemen']))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        $this->updateComplaintStatus->handle(
            $complaint,
            $request->validated('status'),
            $request->user()->id,
            $request->validated('change_note'),
        );

        return back()->with('status', 'Status keluhan berhasil diperbarui.');
    }

    public function storeResponse(StoreComplaintResponseRequest $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($complaint, $validated, $request): void {
            $complaint->responses()->create([
                'responder_id' => $request->user()->id,
                'message' => $validated['message'],
                'visibility' => $validated['visibility'],
                'status_after' => $validated['status_after'] ?? null,
            ]);

            if (! empty($validated['status_after'])) {
                $this->updateComplaintStatus->handle(
                    $complaint,
                    $validated['status_after'],
                    $request->user()->id,
                    'Status diperbarui melalui tanggapan petugas.',
                );
            }
        });

        return back()->with('status', 'Tanggapan keluhan berhasil disimpan.');
    }

    public function escalate(EscalateComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($complaint, $validated, $request): void {
            $lastLevel = (int) $complaint->escalations()->max('level');

            $complaint->escalations()->create([
                'from_unit_id' => $complaint->service_unit_id,
                'to_unit_id' => $validated['to_unit_id'] ?? null,
                'escalated_to' => $validated['escalated_to'] ?? null,
                'escalated_by' => $request->user()->id,
                'level' => $lastLevel + 1,
                'reason' => $validated['reason'],
                'escalated_at' => now(),
            ]);

            $complaint->forceFill([
                'service_unit_id' => $validated['to_unit_id'] ?? $complaint->service_unit_id,
                'assigned_to' => $validated['escalated_to'] ?? $complaint->assigned_to,
            ])->save();

            $this->updateComplaintStatus->handle(
                $complaint,
                'escalated',
                $request->user()->id,
                $validated['reason'],
            );
        });

        return back()->with('status', 'Keluhan berhasil dieskalasikan.');
    }
}
