<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    public const STATUSES = [
        'active' => 'مسجل',
        'left' => 'منقطع',
    ];

    public const GENDERS = [
        'male' => 'ذكر',
        'female' => 'أنثى',
    ];

    protected $fillable = [
        'registration_no', 'name', 'class_id', 'gender', 'birth_date',
        'guardian_name', 'guardian_phone', 'guardian_relation', 'status', 'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getGenderLabelAttribute(): string
    {
        return self::GENDERS[$this->gender] ?? '—';
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];

        return mb_substr($parts[0] ?? '؟', 0, 1).(isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '');
    }

    /** المعدل العام للتلميذ في دورة معينة، مرجح بمعاملات المواد. */
    public function averageForTerm(int $term): ?float
    {
        $grades = $this->grades()
            ->with('subject')
            ->where('term', $term)
            ->whereNotNull('mark')
            ->get();

        if ($grades->isEmpty()) {
            return null;
        }

        $totalWeight = 0.0;
        $total = 0.0;

        foreach ($grades as $grade) {
            $weight = (float) ($grade->subject->coefficient ?? 1);
            $total += (float) $grade->mark * $weight;
            $totalWeight += $weight;
        }

        return $totalWeight > 0 ? round($total / $totalWeight, 2) : null;
    }

    /** عدد الغيابات غير المبررة خلال فترة. */
    public function absencesBetween($from, $to): int
    {
        return $this->attendances()
            ->whereBetween('date', [$from, $to])
            ->where('status', 'absent')
            ->count();
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'like', $like)
                ->orWhere('registration_no', 'like', $like)
                ->orWhere('guardian_name', 'like', $like)
                ->orWhere('guardian_phone', 'like', $like);
        });
    }
}
