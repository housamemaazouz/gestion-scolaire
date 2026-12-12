<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $classes = $user->visibleClasses()->with('teacher')->withCount('students')->get();
        $classIds = $classes->pluck('id');

        $weekStart = Carbon::today()->startOfWeek(Carbon::MONDAY);
        $weekEnd = Carbon::today()->endOfWeek(Carbon::SUNDAY);

        $absencesThisWeek = Attendance::query()
            ->whereIn('class_id', $classIds)
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->where('status', Attendance::ABSENT)
            ->count();

        $excusedThisWeek = Attendance::query()
            ->whereIn('class_id', $classIds)
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->where('status', Attendance::EXCUSED)
            ->count();

        $month = Carbon::now()->format('Y-m');

        $unpaid = Fee::query()
            ->forMonth($month)
            ->unpaid()
            ->whereHas('student', fn ($q) => $q->whereIn('class_id', $classIds))
            ->with('student.schoolClass')
            ->get();

        $stats = [
            'students' => Student::whereIn('class_id', $classIds)->where('status', 'active')->count(),
            'classes' => $classes->count(),
            'absences_week' => $absencesThisWeek,
            'excused_week' => $excusedThisWeek,
            'unpaid_count' => $unpaid->count(),
            'unpaid_amount' => (float) $unpaid->sum('amount'),
            'present_today' => Attendance::whereIn('class_id', $classIds)
                ->whereDate('date', Carbon::today())
                ->where('status', Attendance::PRESENT)
                ->count(),
            'sessions_today' => Attendance::whereIn('class_id', $classIds)
                ->whereDate('date', Carbon::today())
                ->distinct()
                ->count('class_id'),
        ];

        $topAbsent = Student::query()
            ->whereIn('class_id', $classIds)
            ->with('schoolClass')
            ->withCount(['attendances as absences_count' => fn ($q) => $q
                ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->where('status', Attendance::ABSENT)])
            ->orderByDesc('absences_count')
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->filter(fn (Student $student) => $student->absences_count > 0);

        $recentSessions = DB::table('attendances')
            ->join('classes', 'classes.id', '=', 'attendances.class_id')
            ->whereIn('attendances.class_id', $classIds)
            ->select(
                'attendances.date',
                'attendances.class_id',
                'classes.name as class_name',
                'classes.level as class_level',
                DB::raw("sum(case when attendances.status = 'present' then 1 else 0 end) as present_count"),
                DB::raw("sum(case when attendances.status = 'absent' then 1 else 0 end) as absent_count"),
                DB::raw("sum(case when attendances.status = 'excused' then 1 else 0 end) as excused_count"),
                DB::raw('count(*) as total_count')
            )
            ->groupBy('attendances.date', 'attendances.class_id', 'classes.name', 'classes.level')
            ->orderByDesc('attendances.date')
            ->orderBy('classes.level')
            ->limit(6)
            ->get();

        $maxClass = max(1, $classes->max('students_count') ?? 1);

        return view('dashboard', [
            'classes' => $classes,
            'stats' => $stats,
            'topAbsent' => $topAbsent,
            'recentSessions' => $recentSessions,
            'unpaidPreview' => $unpaid->sortByDesc('amount')->take(5),
            'month' => $month,
            'maxClass' => $maxClass,
            'weekRange' => [$weekStart, $weekEnd],
        ]);
    }
}
