<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        $this->authorizeAdmin();

        $teachers = User::query()
            ->orderByRaw("case when role = 'admin' then 0 else 1 end")
            ->orderBy('name')
            ->withCount('schoolClasses')
            ->get();

        return view('teachers.index', [
            'teachers' => $teachers,
            'classesCount' => SchoolClass::count(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('teachers.create', [
            'teacher' => new User(['role' => User::ROLE_TEACHER, 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $this->validated($request);
        $data['password'] = bcrypt($data['password']);

        $teacher = User::create($data);

        return redirect()->route('teachers.index')
            ->with('success', 'تم إنشاء حساب '.$teacher->name.'.');
    }

    public function edit(User $teacher): View
    {
        $this->authorizeAdmin();

        return view('teachers.edit', [
            'teacher' => $teacher,
        ]);
    }

    public function update(Request $request, User $teacher): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $this->validated($request, $teacher);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', 'تم تحديث الحساب.');
    }

    public function destroy(User $teacher): RedirectResponse
    {
        $this->authorizeAdmin();

        if ($teacher->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الخاص.');
        }

        if ($teacher->schoolClasses()->exists()) {
            return back()->with('error', 'هذا الحساب مسند إليه قسم. غيّر أستاذ القسم أولا.');
        }

        $teacher->delete();

        return back()->with('success', 'تم حذف الحساب.');
    }

    private function validated(Request $request, ?User $teacher = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($teacher?->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['nullable', 'boolean'],
            'password' => [$teacher ? 'nullable' : 'required', 'string', 'min:6'],
        ];

        $data = $request->validate($rules, [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.unique' => 'هذا البريد مستعمل من قبل.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
