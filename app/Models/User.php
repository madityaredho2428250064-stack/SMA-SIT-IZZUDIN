<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'nis',
        'nip',
        'class_name',
        'gender',
        'phone',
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

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function studentPoints(): HasMany
    {
        return $this->hasMany(StudentPoint::class, 'student_id');
    }

    public function prestasiPoints(): HasMany
    {
        return $this->hasMany(StudentPoint::class, 'student_id')->where('type', 'prestasi');
    }

    public function pelanggaranPoints(): HasMany
    {
        return $this->hasMany(StudentPoint::class, 'student_id')->where('type', 'pelanggaran');
    }

    public function awardedPoints(): HasMany
    {
        return $this->hasMany(StudentPoint::class, 'teacher_id');
    }

    public function getTotalPrestasiAttribute(): int
    {
        return (int) $this->prestasiPoints()->sum('points');
    }

    public function getTotalPelanggaranAttribute(): int
    {
        return (int) $this->pelanggaranPoints()->sum('points');
    }
}
