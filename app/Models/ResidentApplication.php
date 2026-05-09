<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResidentApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'status',
        'applicant_name',
        'tower',
        'unit',
        'payload',
        'reviewed_by',
        'reviewed_at',
        'review_note',
        'record_type',
        'record_id',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
