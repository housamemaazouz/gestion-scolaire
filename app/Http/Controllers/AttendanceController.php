<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $classes = $user->visibleClasses()->get();

        $sessions = DB::table('attendances')
            ->join('classes', 'classes.id', '=', 'attendances.class_id')
            ->whereIn('attendances.class_id', $classes->pluck('id'))
            ->when($request->filled('class'), fn ($query) => $query->where('attendances.class_id', $request->integer('class')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('attendances.date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('attendances.date', '<=', $request->input('to')))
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
            ->paginate(12)
            ->withQueryString();

        return view('attendances.index', [
            'sessions' => $sessions,
            'classes' => $classes,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $classes = $user->visibleClasses()->get();

        $classId = $request->integer('class') ?: $classes->first()?->id;
        $date = $request->filled('date') ? Carbon::parse($request->input('date')) : Carbon::today();

        $class = $classId ? $classes->firstWhere('id', $classId) : null;

        if (! $class) {
            return view('attendances.create', [
                'classes' => $classes,
                'class' => null,
                'date' => $date,
                'students' => collect(),
                'existing' => collect(),
            ]);
        }

        $students = Student::where('class_id', $class->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $existing = Attendance::where('class_id', $class->id)
            ->whereDate('date', $date)
            ->get()
            ->keyBy('student_id');

        return view('attendances.create', [
            'classes' => $classes,
            'class' => $class,
            'date' => $date,
            'students' => $students,
            'existing' => $existing,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'date' => ['required', 'date'],
            'statuses' => ['required', 'array'],
            'statuses.*' => [Rule::in(array_keys(Attendance::STATUSES))],
            'reasons' => ['array'],
            'reasons.*' => ['nullable', 'string', 'max:120'],
        ], [
            'statuses.required' => 'لم يتم تسجيل أي حالة حضور.',
            'date.required' => 'التاريخ مطلوب.',
        ]);

        $class = SchoolClass::findOrFail($data['class_id']);
        abort_unless($user->isAdmin() || $class->teacher_id === $user->id, 403, 'هذا القسم غير مسند إليك.');

        $date = Carbon::parse($data['date'])->toDateString();

        $studentIds = Student::where('class_id', $class->id)
            ->whereIn('id', array_keys($data['statuses']))
            ->pluck('id');

        foreach ($studentIds as $studentId) {
            $status = $data['statuses'][$studentId];
            $reason = $status === Attendance::EXCUSED
                ? trim((string) ($data['reasons'][$studentId] ?? ''))
                : null;

            $attendance = Attendance::where('student_id', $studentId)
                ->whereDate('date', $date)
                ->first();

            $values = [
                'class_id' => $class->id,
                'status' => $status,
                'reason' => $reason ?: null,
                'recorded_by' => $user->id,
            ];

            if ($attendance) {
                $attendance->update($values);
            } else {
                Attendance::create($values + [
                    'student_id' => $studentId,
                    'date' => $date,
                ]);
            }
        }

        $absent = collect($data['statuses'])->filter(fn ($status) => $status !== Attendance::PRESENT)->count();

        return redirect()
            ->route('attendances.create', ['class' => $class->id, 'date' => $date])
            ->with('success', 'تم حفظ حضور قسم '.$class->name.' ليوم '.Carbon::parse($date)->locale('ar')->translatedFormat('l j F Y').' — '.$absent.' حالة غياب.');
    }
}
