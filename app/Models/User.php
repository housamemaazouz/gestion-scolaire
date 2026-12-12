<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'teacher';

    public const ROLES = [
        self::ROLE_ADMIN => 'مدير المؤسسة',
        self::ROLE_TEACHER => 'أستاذ',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'role', 'password', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    /** الأقسام التي يشرف عليها الأستاذ. */
    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    /** الأقسام المتاحة لهذا المستخدم: كل الأقسام للمدير، وأقسامه فقط للأستاذ. */
    public function visibleClasses()
    {
        return $this->isAdmin()
            ? SchoolClass::query()->orderBy('level')->orderBy('name')
            : $this->schoolClasses()->orderBy('level')->orderBy('name');
    }

    public function scopeTeachers($query)
    {
        return $query->where('role', self::ROLE_TEACHER);
    }
}
