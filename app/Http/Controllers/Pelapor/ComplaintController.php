<?php

namespace App\Http\Controllers\Pelapor;

use App\Actions\Complaints\CreateComplaint;
use App\Http\Controllers\Controller;
use App\Http\Requests\Complaint\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(
        protected CreateComplaint $createComplaint,
    ) {
    }

    public function index(Request $request): View
    {
        $selectedQuery = trim((string) $request->string('q'));
        $selectedStatus = trim((string) $request->string('status'));

        $complaints = Complaint::query()
            ->with(['category', 'serviceUnit'])
            ->where('reported_by', $request->user()->id)
            ->when($selectedQuery !== '', function ($query) use ($selectedQuery) {
                $query->where(function ($subQuery) use ($selectedQuery) {
                    $subQuery
                        ->where('ticket_number', 'like', '%'.$selectedQuery.'%')
                        ->orWhere('title', 'like', '%'.$selectedQuery.'%')
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', '%'.$selectedQuery.'%'))
                        ->orWhereHas('serviceUnit', fn ($unitQuery) => $unitQuery->where('name', 'like', '%'.$selectedQuery.'%'));
                });
            })
            ->when($selectedStatus !== '', fn ($query) => $query->where('status', $selectedStatus))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelapor.complaints.index', compact('complaints', 'selectedQuery', 'selectedStatus'));
    }

    public function create(): View
    {
        return view('pelapor.complaints.create', [
            'categories' => ComplaintCategory::query()
                ->with('serviceUnit')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $complaint = $this->createComplaint->handle(
            $request->safe()->except('attachments'),
            $request->user()->id,
            $request->file('attachments', []),
        );

        return redirect()
            ->route('pelapor.complaints.show', $complaint)
            ->with('status', "Keluhan {$complaint->ticket_number} berhasil dikirim.");
    }

    public function show(Request $request, Complaint $complaint): View
    {
        abort_unless($complaint->reported_by === $request->user()->id, 403);

        $complaint->load([
            'category.serviceUnit',
            'serviceUnit',
            'attachments',
            'statusHistories.changer',
            'responses.responder',
            'escalations.fromUnit',
            'escalations.toUnit',
        ]);

        return view('pelapor.complaints.show', compact('complaint'));
    }
}
