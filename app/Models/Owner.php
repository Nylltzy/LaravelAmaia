<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string|null $unit_label
 * @property string|null $tower
 * @property string|null $parking
 * @property string|null $title
 * @property string|null $first_name
 * @property string|null $middle_name
 * @property string|null $last_name
 * @property \Illuminate\Support\Carbon|null $birthdate
 * @property string|null $gender
 * @property string|null $civil_status
 * @property string|null $nationality
 * @property string|null $acr_no
 * @property string|null $company_name
 * @property string|null $profession
 * @property string|null $tin
 * @property string|null $permanent_address
 * @property string|null $mailing_address
 * @property string|null $mobile_phone
 * @property string|null $home_phone
 * @property string|null $work_phone
 * @property string|null $email_personal
 * @property string|null $email_work
 * @property string|null $hobbies
 * @property string|null $sports
 * @property array|null $spouse_data
 * @property array|null $kids
 * @property array|null $relatives
 * @property array|null $helpers
 * @property array|null $special_needs
 * @property array|null $vehicles
 * @property array|null $emergency_contacts
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $updater
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UnitOwnerAssignment> $unitAssignments
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Document> $documents
 */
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
        'gender',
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
