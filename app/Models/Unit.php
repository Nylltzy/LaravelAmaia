<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'tower',
        'unit_no',
        'status',
    ];

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function ownerAssignments()
    {
        return $this->hasMany(UnitOwnerAssignment::class);
    }

    public function historyEntries()
    {
        return $this->hasMany(UnitHistoryEntry::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
