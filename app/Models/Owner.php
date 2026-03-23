<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Owner extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'unit_label',
        'tower',
        'parking',
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'birthdate',
        'civil_status',
        'nationality',
        'acr_no',
        'company_name',
        'profession',
        'tin',
        'permanent_address',
        'mailing_address',
        'mobile_phone',
        'home_phone',
        'work_phone',
        'email_personal',
        'email_work',
        'hobbies',
        'sports',
        'spouse_data',
        'kids',
        'relatives',
        'helpers',
        'special_needs',
        'vehicles',
        'emergency_contacts',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'deleted_at' => 'datetime',
            'spouse_data' => 'array',
            'kids' => 'array',
            'relatives' => 'array',
            'helpers' => 'array',
            'special_needs' => 'array',
            'vehicles' => 'array',
            'emergency_contacts' => 'array',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function unitAssignments()
    {
        return $this->hasMany(UnitOwnerAssignment::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
