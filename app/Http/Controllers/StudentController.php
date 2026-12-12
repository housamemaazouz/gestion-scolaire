<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $classes = $user->visibleClasses()->get();

        $students = Student::query()
            ->with('schoolClass')
            ->whereIn('class_id', $classes->pluck('id'))
            ->search($request->input('q'))
            ->when($request->filled('class'), fn ($query) => $query->where('class_id', $request->integer('class')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $base = Student::whereIn('class_id', $classes->pluck('id'));

        return view('students.index', [
            'students' => $students,
            'classes' => $classes,
            'summary' => [
                'total' => (clone $base)->count(),
                'active' => (clone $base)->where('status', 'active')->count(),
                'left' => (clone $base)->where('status', 'left')->count(),
                'boys' => (clone $base)->where('gender', 'male')->count(),
                'girls' => (clone $base)->where('gender', 'female')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin();

        $classes = SchoolClass::orderBy('level')->orderBy('name')->get();

        return view('students.create', [
            'student' => new Student([
                'class_id' => $request->integer('class') ?: $classes->first()?->id,
                'status' => 'active',
                'gender' => 'male',
                'registration_no' => $this->suggestRegistrationNumber(),
            ]),
            'classes' => $classes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $student = Student::create($this->validated($request));

        return redirect()->route('students.show', $student)
            ->with('success', 'تمت إضافة التلميذ '.$student->name.' بنجاح.');
    }

    public function show(Request $request, Student $student): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $student->schoolClass?->teacher_id === $user->id, 403);

        $student->load('schoolClass.teacher');

        $term = (int) $request->input('term', 1);
        $term = in_array($term, array_keys(config('school.terms')), true) ? $term : 1;

        $grades = $student->grades()
            ->with('subject')
            ->where('term', $term)
            ->get()
            ->sortBy(fn ($grade) => $grade->subject->name);

        $monthStart = Carbon::now()->startOfMonth();

        $attendanceSummary = [
            'present' => $student->attendances()->where('date', '>=', $monthStart)->where('status', Attendance::PRESENT)->count(),
            'absent' => $student->attendances()->where('date', '>=', $monthStart)->where('status', Attendance::ABSENT)->count(),
            'excused' => $student->attendances()->where('date', '>=', $monthStart)->where('status', Attendance::EXCUSED)->count(),
        ];

        $lastAbsences = $student->attendances()
            ->whereIn('status', [Attendance::ABSENT, Attendance::EXCUSED])
            ->orderByDesc('date')
            ->limit(6)
            ->get();

        return view('students.show', [
            'student' => $student,
            'term' => $term,
            'grades' => $grades,
            'terms' => config('school.terms'),
            'average' => $student->averageForTerm($term),
            'attendanceSummary' => $attendanceSummary,
            'lastAbsences' => $lastAbsences,
            'fees' => $student->fees()->orderByDesc('month')->limit(6)->get(),
        ]);
    }

    public function edit(Student $student): View
    {
        $this->authorizeAdmin();

        return view('students.edit', [
            'student' => $student,
            'classes' => SchoolClass::orderBy('level')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $this->authorizeAdmin();

        $student->update($this->validated($request, $student));

        return redirect()->route('students.show', $student)
            ->with('success', 'تم تحديث معلومات التلميذ.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorizeAdmin();

        $name = $student->name;
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'تم حذف التلميذ '.$name.'.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'registration_no' => [
                'required', 'string', 'max:20',
                Rule::unique('students', 'registration_no')->ignore($student?->id),
            ],
            'class_id' => ['required', Rule::exists('classes', 'id')],
            'gender' => ['required', Rule::in(array_keys(Student::GENDERS))],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'guardian_name' => ['required', 'string', 'max:120'],
            'guardian_phone' => ['required', 'string', 'max:30'],
            'guardian_relation' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(array_keys(Student::STATUSES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'اسم التلميذ مطلوب.',
            'registration_no.required' => 'رقم التسجيل مطلوب.',
            'registration_no.unique' => 'رقم التسجيل مستعمل من قبل.',
            'class_id.required' => 'اختر القسم.',
            'guardian_name.required' => 'اسم الولي مطلوب.',
            'guardian_phone.required' => 'رقم هاتف الولي مطلوب.',
        ]);
    }

    private function suggestRegistrationNumber(): string
    {
        $year = Carbon::now()->format('Y');
        $last = Student::where('registration_no', 'like', $year.'-%')
            ->orderByDesc('registration_no')
            ->value('registration_no');

        $next = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $year.'-'.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
