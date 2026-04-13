<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int|null $owner_id
 * @property int|null $tenant_id
 * @property int|null $unit_id
 * @property string|null $category
 * @property string|null $title
 * @property string|null $description
 * @property string $file_path
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $uploaded_by
 *
 * @method static self create(array $attributes = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Document query()
 * @mixin \Eloquent
 *
 * @property-read \App\Models\Owner|null $owner
 * @property-read \App\Models\Tenant|null $tenant
 * @property-read \App\Models\Unit|null $unit
 * @property-read \App\Models\User|null $uploader
 */
class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'tenant_id',
        'unit_id',
        'category',
        'title',
        'description',
        'file_path',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
