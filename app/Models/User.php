<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected ?array $cachedPermissionSlugs = null;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'user_id');
    }

    public function verifiedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'verified_by');
    }

    /**
     * Ambil daftar slug permission milik role pengguna (di-cache per request).
     *
     * @return array<int, string>
     */
    public function getPermissionSlugs(): array
    {
        if ($this->cachedPermissionSlugs !== null) {
            return $this->cachedPermissionSlugs;
        }

        if (! $this->role_id) {
            return $this->cachedPermissionSlugs = [];
        }

        $this->loadMissing('role.permissions');

        $this->cachedPermissionSlugs = $this->role
            ? $this->role->permissions->pluck('slug')->all()
            : [];

        return $this->cachedPermissionSlugs;
    }

    public function clearPermissionCache(): void
    {
        $this->cachedPermissionSlugs = null;
    }

    public function hasPermission(string $slug): bool
    {
        return in_array($slug, $this->getPermissionSlugs(), true);
    }

    /**
     * @param  array<int, string>  $slugs
     */
    public function hasAnyPermission(array $slugs): bool
    {
        $userPermissions = $this->getPermissionSlugs();

        foreach ($slugs as $slug) {
            if (in_array($slug, $userPermissions, true)) {
                return true;
            }
        }

        return false;
    }

    public function isStaffOrAdmin(): bool
    {
        return $this->hasAnyPermission([
            'categories.manage',
            'cars.create',
            'cars.update',
            'cars.delete',
            'rentals.manage_all',
            'rentals.delete',
            'users.manage',
            'rbac.manage',
        ]);
    }
}
