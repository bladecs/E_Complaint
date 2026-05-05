<?php

namespace App\Actions\Complaints;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateComplaint
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $attachments
     */
    public function handle(array $data, int $reporterId, array $attachments = []): Complaint
    {
        return DB::transaction(function () use ($data, $reporterId, $attachments): Complaint {
            $category = ComplaintCategory::query()
                ->with('serviceUnit')
                ->findOrFail($data['complaint_category_id']);

            $status = $category->service_unit_id ? 'routed' : 'submitted';
            $submittedAt = now();

            $complaint = Complaint::query()->create([
                'ticket_number' => $this->generateTicketNumber(),
                'reported_by' => $reporterId,
                'complaint_category_id' => $category->id,
                'service_unit_id' => $category->service_unit_id,
                'title' => $data['title'],
                'description' => $data['description'],
                'location' => $data['location'] ?? null,
                'priority' => $category->priority,
                'status' => $status,
                'submitted_at' => $submittedAt,
                'due_at' => $submittedAt->copy()->addHours((int) $category->sla_hours),
            ]);

            $complaint->statusHistories()->create([
                'from_status' => null,
                'to_status' => $status,
                'changed_by' => $reporterId,
                'change_note' => $status === 'routed'
                    ? 'Keluhan dikirim dan otomatis diarahkan ke unit layanan terkait.'
                    : 'Keluhan dikirim dan menunggu pengarahan unit layanan.',
                'created_at' => now(),
            ]);

            foreach ($attachments as $attachment) {
                $path = $attachment->store('complaint-attachments', 'public');

                $complaint->attachments()->create([
                    'file_name' => $attachment->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $attachment->getClientMimeType() ?: 'application/octet-stream',
                    'file_size' => $attachment->getSize(),
                    'uploaded_by' => $reporterId,
                ]);
            }

            return $complaint->fresh(['category.serviceUnit', 'reporter', 'attachments']);
        });
    }

    protected function generateTicketNumber(): string
    {
        $prefix = 'ECM-'.now()->format('Ymd');

        $latest = Complaint::query()
            ->where('ticket_number', 'like', $prefix.'-%')
            ->lockForUpdate()
            ->latest('id')
            ->value('ticket_number');

        $sequence = $latest ? ((int) Str::afterLast($latest, '-')) + 1 : 1;

        return $prefix.'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
