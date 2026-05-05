<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComplaintCategory extends Model
{
    protected $fillable = [
        'service_unit_id',
        'name',
        'code',
        'description',
        'priority',
        'sla_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sla_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function serviceUnit(): BelongsTo
    {
        return $this->belongsTo(ServiceUnit::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
