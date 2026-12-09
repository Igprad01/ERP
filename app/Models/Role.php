<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    public const PERMISSIONS = [
        'dashboard' => 'Dashboard',
        'kategori' => 'Master Kategori',
        'trip' => 'Transaksi Trip & Aktivitas',
        'keuangan' => 'Transaksi Keuangan',
        'laporan' => 'Laporan',
        'akun' => 'Kelola Akun',
        'role' => 'Kelola Role',
    ];

    protected $fillable = [
        'name',
        'deskripsi',
        'permissions',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    /**
     * Get the users associated with the role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function allows(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? [], true);
    }
}
