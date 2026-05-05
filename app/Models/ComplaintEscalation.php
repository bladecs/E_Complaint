<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintEscalation extends Model
{
    protected $fillable = [
        'complaint_id',
        'from_unit_id',
        'to_unit_id',
        'escalated_to',
        'escalated_by',
        'level',
        'reason',
        'escalated_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'escalated_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function fromUnit(): BelongsTo
    {
        return $this->belongsTo(ServiceUnit::class, 'from_unit_id');
    }

    public function toUnit(): BelongsTo
    {
        return $this->belongsTo(ServiceUnit::class, 'to_unit_id');
    }

    public function escalatedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalated_to');
    }

    public function escalator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }
}
