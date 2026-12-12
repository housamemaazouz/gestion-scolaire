<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $classes = $user->visibleClasses()->get();

        $classId = $request->integer('class') ?: $classes->first()?->id;
        $class = $classId ? $classes->firstWhere('id', $classId) : null;

        $terms = config('school.terms');
        $term = (int) $request->input('term', 1);
        $term = array_key_exists($term, $terms) ? $term : 1;

        $subjects = $class ? Subject::where('class_id', $class->id)->orderBy('name')->get() : collect();
        $subjectId = $request->integer('subject') ?: $subjects->first()?->id;
        $subject = $subjectId ? $subjects->firstWhere('id', $subjectId) : null;

        $students = $class
            ? Student::where('class_id', $class->id)->where('status', 'active')->orderBy('name')->get()
            : collect();

        $marks = $subject
            ? Grade::where('subject_id', $subject->id)
                ->where('term', $term)
                ->get()
                ->keyBy('student_id')
            : collect();

        $averages = $students->mapWithKeys(fn (Student $student) => [
            $student->id => $student->averageForTerm($term),
        ]);

        return view('grades.index', [
            'classes' => $classes,
            'class' => $class,
            'subjects' => $subjects,
            'subject' => $subject,
            'students' => $students,
            'marks' => $marks,
            'averages' => $averages,
            'terms' => $terms,
            'term' => $term,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'term' => ['required', 'integer', 'in:1,2,3'],
            'marks' => ['array'],
            'marks.*' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ], [
            'marks.*.numeric' => 'النقطة يجب أن تكون رقما.',
            'marks.*.max' => 'النقطة لا يمكن أن تتجاوز 20.',
            'marks.*.min' => 'النقطة لا يمكن أن تكون سالبة.',
        ]);

        $class = SchoolClass::findOrFail($data['class_id']);
        abort_unless($user->isAdmin() || $class->teacher_id === $user->id, 403, 'هذا القسم غير مسند إليك.');

        $subject = Subject::findOrFail($data['subject_id']);
        abort_unless($subject->class_id === $class->id, 422, 'المادة لا تنتمي إلى هذا القسم.');

        $studentIds = Student::where('class_id', $class->id)->pluck('id');

        foreach ($data['marks'] ?? [] as $studentId => $mark) {
            if (! $studentIds->contains((int) $studentId)) {
                continue;
            }

            Grade::updateOrCreate(
                ['student_id' => $studentId, 'subject_id' => $subject->id, 'term' => $data['term']],
                ['mark' => $mark === '' || $mark === null ? null : $mark]
            );
        }

        return redirect()
            ->route('grades.index', ['class' => $class->id, 'subject' => $subject->id, 'term' => $data['term']])
            ->with('success', 'تم حفظ نقط مادة '.$subject->name.' — '.config('school.terms')[$data['term']].'.');
    }
}
