<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function createdOwners()
    {
        return $this->hasMany(Owner::class, 'created_by');
    }

    public function updatedOwners()
    {
        return $this->hasMany(Owner::class, 'updated_by');
    }

    public function createdTenants()
    {
        return $this->hasMany(Tenant::class, 'created_by');
    }

    public function updatedTenants()
    {
        return $this->hasMany(Tenant::class, 'updated_by');
    }

    public function createdLeases()
    {
        return $this->hasMany(Lease::class, 'created_by');
    }

    public function updatedLeases()
    {
        return $this->hasMany(Lease::class, 'updated_by');
    }

    public function createdOwnerAssignments()
    {
        return $this->hasMany(UnitOwnerAssignment::class, 'created_by');
    }

    public function updatedOwnerAssignments()
    {
        return $this->hasMany(UnitOwnerAssignment::class, 'updated_by');
    }

    public function createdUnitHistoryEntries()
    {
        return $this->hasMany(UnitHistoryEntry::class, 'created_by');
    }

    public function uploadedDocuments()
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class, 'user_id');
    }
}
