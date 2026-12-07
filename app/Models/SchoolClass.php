<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'homeroom_teacher',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'class_name', 'name')->where('role', 'siswa');
    }
}
