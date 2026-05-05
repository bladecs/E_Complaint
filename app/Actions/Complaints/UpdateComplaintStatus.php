<?php

namespace App\Actions\Complaints;

use App\Models\Complaint;
use Illuminate\Support\Facades\DB;

class UpdateComplaintStatus
{
    public function handle(Complaint $complaint, string $status, int $actorId, ?string $note = null): Complaint
    {
        return DB::transaction(function () use ($complaint, $status, $actorId, $note): Complaint {
            $previousStatus = $complaint->status;
            $timestampUpdates = match ($status) {
                'in_progress' => ['first_responded_at' => $complaint->first_responded_at ?? now()],
                'resolved' => ['resolved_at' => now()],
                'closed' => ['closed_at' => now()],
                'rejected' => ['rejected_at' => now()],
                default => [],
            };

            $complaint->forceFill(array_merge([
                'status' => $status,
            ], $timestampUpdates))->save();

            if ($previousStatus !== $status) {
                $complaint->statusHistories()->create([
                    'from_status' => $previousStatus,
                    'to_status' => $status,
                    'changed_by' => $actorId,
                    'change_note' => $note,
                    'created_at' => now(),
                ]);
            }

            return $complaint->fresh([
                'reporter',
                'category.serviceUnit',
                'serviceUnit',
                'statusHistories.changer',
            ]);
        });
    }
}
