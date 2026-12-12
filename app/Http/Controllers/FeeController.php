<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class FeeController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $month = $this->resolveMonth($request->input('month'));
        $classes = SchoolClass::orderBy('level')->orderBy('name')->get();

        $fees = Fee::query()
            ->with('student.schoolClass')
            ->forMonth($month)
            ->when($request->filled('class'), fn ($query) => $query->whereHas('student', fn ($q) => $q->where('class_id', $request->integer('class'))))
            ->when($request->input('status') === 'unpaid', fn ($query) => $query->unpaid())
            ->when($request->input('status') === 'paid', fn ($query) => $query->paid())
            ->orderBy('paid_at')
            ->paginate(15)
            ->withQueryString();

        $monthQuery = Fee::forMonth($month);
        $unpaidQuery = Fee::forMonth($month)->unpaid();

        $activeStudents = Student::where('status', 'active')->count();
        $missing = max(0, $activeStudents - Fee::forMonth($month)->count());

        return view('fees.index', [
            'fees' => $fees,
            'classes' => $classes,
            'month' => $month,
            'summary' => [
                'total' => (clone $monthQuery)->count(),
                'paid' => (clone $monthQuery)->paid()->count(),
                'unpaid' => (clone $unpaidQuery)->count(),
                'due' => (float) (clone $unpaidQuery)->sum('amount'),
                'collected' => (float) (clone $monthQuery)->paid()->sum('amount'),
                'missing' => $missing,
            ],
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $month = $this->resolveMonth($request->input('month'));
        $amount = (float) config('school.monthly_fee');
        $created = 0;

        Student::where('status', 'active')
            ->whereNotIn('id', Fee::forMonth($month)->select('student_id'))
            ->chunkById(200, function ($students) use ($month, $amount, &$created) {
                foreach ($students as $student) {
                    Fee::create([
                        'student_id' => $student->id,
                        'month' => $month,
                        'amount' => $amount,
                    ]);
                    $created++;
                }
            });

        return redirect()
            ->route('fees.index', ['month' => $month])
            ->with('success', $created > 0
                ? 'تم إنشاء '.$created.' واجبا شهريا لشهر '.$this->monthLabel($month).'.'
                : 'كل التلاميذ لديهم واجب مسجل لهذا الشهر.');
    }

    public function toggle(Fee $fee): RedirectResponse
    {
        $this->authorizeAdmin();

        $fee->update(['paid_at' => $fee->paid_at ? null : now()]);

        return back()->with('success', $fee->paid_at
            ? 'تم تسجيل أداء واجب '.$fee->student->name.' لشهر '.$this->monthLabel($fee->month).'.'
            : 'تم إرجاع واجب '.$fee->student->name.' إلى غير مؤدى.');
    }

    public function update(Request $request, Fee $fee): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0', 'max:99999'],
            'note' => ['nullable', 'string', 'max:120'],
        ], [
            'amount.required' => 'المبلغ مطلوب.',
            'amount.numeric' => 'المبلغ يجب أن يكون رقما.',
        ]);

        $fee->update($data);

        return back()->with('success', 'تم تحديث مبلغ الواجب.');
    }

    public function destroy(Fee $fee): RedirectResponse
    {
        $this->authorizeAdmin();

        $fee->delete();

        return back()->with('success', 'تم حذف سطر الواجب.');
    }

    private function resolveMonth(?string $month): string
    {
        if ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            return $month;
        }

        return Carbon::now()->format('Y-m');
    }

    private function monthLabel(string $month): string
    {
        return Carbon::createFromFormat('Y-m', $month)->locale('ar')->translatedFormat('F Y');
    }
}
