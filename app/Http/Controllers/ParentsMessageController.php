<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Support\AttendanceMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ParentsMessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $classes = $user->visibleClasses()->get();

        $classId = $request->integer('class') ?: $classes->first()?->id;
        $class = $classId ? $classes->firstWhere('id', $classId) : null;
        $date = $request->filled('date') ? Carbon::parse($request->input('date')) : Carbon::today();

        $attendances = $class
            ? Attendance::with('student')
                ->where('class_id', $class->id)
                ->whereDate('date', $date)
                ->get()
                ->sortBy(fn (Attendance $attendance) => $attendance->student->name)
                ->values()
            : collect();

        $message = $class && $attendances->isNotEmpty()
            ? AttendanceMessage::build($class, $date, $attendances)
            : null;

        return view('messages.index', [
            'classes' => $classes,
            'class' => $class,
            'date' => $date,
            'attendances' => $attendances,
            'message' => $message,
            'activeStudents' => $class ? Student::where('class_id', $class->id)->where('status', 'active')->count() : 0,
        ]);
    }
}
