<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(Request $request): View
    {
        $classes = $request->user()->visibleClasses()
            ->with('teacher')
            ->withCount('students')
            ->get();

        return view('classes.index', [
            'classes' => $classes,
            'totalStudents' => $classes->sum('students_count'),
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('classes.create', [
            'class' => new SchoolClass(['capacity' => 30]),
            'teachers' => User::teachers()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $class = SchoolClass::create($this->validated($request));

        return redirect()->route('classes.show', $class)
            ->with('success', 'تم إنشاء القسم '.$class->name.' — '.$class->level.'.');
    }

    public function show(Request $request, SchoolClass $class): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $class->teacher_id === $user->id, 403);

        $class->load(['teacher', 'students' => fn ($query) => $query->orderBy('name'), 'subjects']);

        return view('classes.show', [
            'class' => $class,
        ]);
    }

    public function edit(SchoolClass $class): View
    {
        $this->authorizeAdmin();

        return view('classes.edit', [
            'class' => $class,
            'teachers' => User::teachers()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $this->authorizeAdmin();

        $class->update($this->validated($request, $class));

        return redirect()->route('classes.show', $class)
            ->with('success', 'تم تحديث القسم.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        $this->authorizeAdmin();

        if ($class->students()->exists()) {
            return back()->with('error', 'لا يمكن حذف قسم به تلاميذ. انقل التلاميذ إلى قسم آخر أولا.');
        }

        $class->delete();

        return redirect()->route('classes.index')->with('success', 'تم حذف القسم.');
    }

    public function storeSubject(Request $request, SchoolClass $class): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('subjects')->where('class_id', $class->id)],
            'coefficient' => ['required', 'numeric', 'min:0.5', 'max:9'],
        ], [
            'name.unique' => 'هذه المادة موجودة في هذا القسم.',
            'name.required' => 'اسم المادة مطلوب.',
        ]);

        $class->subjects()->create($data);

        return back()->with('success', 'تمت إضافة المادة.');
    }

    public function destroySubject(SchoolClass $class, Subject $subject): RedirectResponse
    {
        $this->authorizeAdmin();

        abort_unless($subject->class_id === $class->id, 404);

        $subject->delete();

        return back()->with('success', 'تم حذف المادة.');
    }

    private function validated(Request $request, ?SchoolClass $class = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:60',
                Rule::unique('classes')->where('level', $request->input('level'))->ignore($class?->id),
            ],
            'level' => ['required', 'string', 'max:60'],
            'teacher_id' => ['nullable', Rule::exists('users', 'id')],
            'room' => ['nullable', 'string', 'max:40'],
            'capacity' => ['required', 'integer', 'min:1', 'max:60'],
        ], [
            'name.required' => 'اسم القسم مطلوب.',
            'name.unique' => 'يوجد قسم بنفس الاسم في هذا المستوى.',
            'level.required' => 'المستوى مطلوب.',
            'capacity.required' => 'الطاقة الاستيعابية مطلوبة.',
        ]);
    }
}
