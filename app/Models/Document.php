<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int|null $owner_id
 * @property int|null $tenant_id
 * @property int|null $unit_id
 * @property string|null $category
 * @property string|null $title
 * @property string|null $description
 * @property string $file_path
 * @property string $storage_disk
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $uploaded_by
 *
 * @method static self create(array $attributes = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Document query()
 *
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
        'storage_disk',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function displayTitle(): string
    {
        return $this->title ?: pathinfo($this->file_path, PATHINFO_FILENAME);
    }

    public function fileType(): string
    {
        $extension = pathinfo($this->file_path, PATHINFO_EXTENSION);

        if ($extension !== '') {
            return strtoupper($extension);
        }

        return match ($this->mime_type) {
            'application/pdf' => 'PDF',
            'image/jpeg' => 'JPG',
            'image/png' => 'PNG',
            'image/webp' => 'WEBP',
            default => 'FILE',
        };
    }

    public function downloadFilename(): string
    {
        $title = $this->displayTitle();
        $extension = strtolower($this->fileType());

        if ($extension === 'file' || pathinfo($title, PATHINFO_EXTENSION) !== '') {
            return $title;
        }

        return $title.'.'.$extension;
    }
}
