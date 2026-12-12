<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\SchoolClass;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * يبني رسالة نصية موجزة لأولياء التلاميذ حول حضور قسم في يوم معين،
 * جاهزة للنسخ واللصق في واتساب.
 */
class AttendanceMessage
{
    public static function build(SchoolClass $class, Carbon $date, Collection $attendances): string
    {
        $total = $attendances->count();
        $present = $attendances->where('status', Attendance::PRESENT)->count();
        $absent = $attendances->where('status', Attendance::ABSENT)->count();
        $excused = $attendances->where('status', Attendance::EXCUSED)->count();

        $lines = [];
        $lines[] = 'السلام عليكم ورحمة الله،';
        $lines[] = config('school.name').' — '.$class->name.' ('.$class->level.')';
        $lines[] = 'تاريخ: '.$date->copy()->locale('ar')->translatedFormat('l j F Y');
        $lines[] = '';
        $lines[] = 'إجمالي التلاميذ: '.$total;
        $lines[] = 'الحاضرون: '.$present;
        $lines[] = 'الغائبون: '.$absent;

        if ($excused > 0) {
            $lines[] = 'غياب بعذر: '.$excused;
        }

        $absents = $attendances
            ->whereIn('status', [Attendance::ABSENT, Attendance::EXCUSED])
            ->sortBy(fn (Attendance $attendance) => $attendance->student->name);

        if ($absents->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'التلاميذ الغائبون:';

            foreach ($absents as $attendance) {
                $line = '• '.$attendance->student->name;

                if ($attendance->status === Attendance::EXCUSED) {
                    $line .= $attendance->reason ? ' (بعذر: '.$attendance->reason.')' : ' (بعذر)';
                }

                $lines[] = $line;
            }
        } else {
            $lines[] = '';
            $lines[] = 'كل التلاميذ حاضرون، والحمد لله.';
        }

        $lines[] = '';
        $lines[] = 'إدارة المؤسسة — الهاتف: '."\u{200E}".config('school.phone')."\u{200E}";

        return implode("\n", $lines);
    }
}
