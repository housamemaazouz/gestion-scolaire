@extends('layouts.app')

@section('title', 'التلاميذ')
@section('heading', 'التلاميذ')
@section('subheading', 'لائحة التلاميذ مع معلومات الأولياء')

@section('content')
    <div class="page-head">
        <div>
            <h2>لائحة التلاميذ</h2>
            <div class="sub">{{ $summary['total'] }} تلميذا · {{ $summary['active'] }} مسجل · {{ $summary['left'] }} منقطع</div>
        </div>
        <div class="page-actions">
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('students.create') }}">+ إضافة تلميذ</a>
            @endif
        </div>
    </div>

    <div class="stat-inline mb-16">
        <span>ذكور: <b>{{ $summary['boys'] }}</b></span>
        <span>إناث: <b>{{ $summary['girls'] }}</b></span>
        <span>الأقسام: <b>{{ $classes->count() }}</b></span>
    </div>

    <section class="card">
        <form class="filters" method="GET" action="{{ route('students.index') }}">
            <div class="field grow">
                <label for="q">بحث</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="الاسم، رقم التسجيل، الولي، الهاتف">
            </div>
            <div class="field">
                <label for="class">القسم</label>
                <select id="class" name="class">
                    <option value="">كل الأقسام</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((int) request('class') === $class->id)>{{ $class->name }} — {{ $class->level }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="status">الحالة</label>
                <select id="status" name="status">
                    <option value="">الكل</option>
                    @foreach (\App\Models\Student::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">تصفية</button>
            @if (request()->hasAny(['q', 'class', 'status']))
                <a class="btn btn-ghost" href="{{ route('students.index') }}">مسح</a>
            @endif
        </form>

        @if ($students->isEmpty())
            <div class="empty-state">
                <strong>لا يوجد تلاميذ مطابقون</strong>
                غير معايير البحث أو أضف تلميذا جديدا.
            </div>
        @else
            <div class="rows">
                @foreach ($students as $student)
                    <div class="row">
                        <div class="row-main">
                            @include('partials.avatar', ['student' => $student])
                            <div>
                                <div class="title">{{ $student->name }}</div>
                                <div class="sub">{{ $student->registration_no }} — {{ $student->gender_label }}</div>
                            </div>
                        </div>
                        <div class="row-meta">
                            <span class="label">القسم</span>
                            {{ $student->schoolClass?->name }} — {{ $student->schoolClass?->level }}
                        </div>
                        <div class="row-meta">
                            <span class="label">ولي الأمر</span>
                            {{ $student->guardian_name }}
                            <span class="ltr" style="display:inline-block">{{ $student->guardian_phone }}</span>
                        </div>
                        <div class="row-end">
                            <span class="badge {{ $student->status === 'active' ? 'badge-green' : 'badge-gray' }}">{{ $student->status_label }}</span>
                            <a class="btn btn-sm" href="{{ route('students.show', $student) }}">الملف</a>
                            @if (auth()->user()->isAdmin())
                                <a class="btn btn-sm btn-ghost" href="{{ route('students.edit', $student) }}">تعديل</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @include('partials.pagination', ['paginator' => $students])
        @endif
    </section>
@endsection
