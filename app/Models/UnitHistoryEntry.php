<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitHistoryEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'role',
        'person_name',
        'tower',
        'unit_no',
        'contract_start',
        'contract_end',
        'metadata',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'contract_start' => 'date',
            'contract_end' => 'date',
            'metadata' => 'array',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
