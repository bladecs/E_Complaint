<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'submitted',
        'routed',
        'in_progress',
        'waiting_response',
        'resolved',
        'closed',
        'rejected',
        'escalated',
    ];

    protected $fillable = [
        'ticket_number',
        'reported_by',
        'complaint_category_id',
        'service_unit_id',
        'assigned_to',
        'title',
        'description',
        'location',
        'priority',
        'status',
        'submitted_at',
        'due_at',
        'first_responded_at',
        'resolved_at',
        'closed_at',
        'rejected_at',
        'satisfaction_score',
        'satisfaction_note',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'due_at' => 'datetime',
            'first_responded_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'rejected_at' => 'datetime',
            'satisfaction_score' => 'integer',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComplaintCategory::class, 'complaint_category_id');
    }

    public function serviceUnit(): BelongsTo
    {
        return $this->belongsTo(ServiceUnit::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ComplaintAttachment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ComplaintStatusHistory::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class);
    }

    public function escalations(): HasMany
    {
        return $this->hasMany(ComplaintEscalation::class);
    }

    public function isOverdue(): bool
    {
        return $this->due_at !== null
            && $this->due_at->isPast()
            && ! in_array($this->status, ['resolved', 'closed', 'rejected'], true);
    }
}
