<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    public const PRESENT = 'present';
    public const ABSENT = 'absent';
    public const EXCUSED = 'excused';

    public const STATUSES = [
        self::PRESENT => 'حاضر',
        self::ABSENT => 'غائب',
        self::EXCUSED => 'غائب بعذر',
    ];

    protected $fillable = [
        'student_id', 'class_id', 'date', 'status', 'reason', 'recorded_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
