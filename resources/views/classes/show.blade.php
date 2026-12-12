@extends('layouts.app')

@section('title', 'قسم')
@section('heading', 'تفاصيل القسم')
@section('subheading', $class->name.' — '.$class->level)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $class->name }} — {{ $class->level }}</h2>
            <div class="sub">{{ $class->students->count() }} تلميذا · الأستاذ: {{ $class->teacher?->name ?? 'غير مسند' }}</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('attendances.create', ['class' => $class->id]) }}">تسجيل الحضور</a>
            <a class="btn" href="{{ route('grades.index', ['class' => $class->id]) }}">النقط</a>
            <a class="btn" href="{{ route('messages.index', ['class' => $class->id]) }}">رسالة الأولياء</a>
            @if (auth()->user()->isAdmin())
                <a class="btn btn-ghost" href="{{ route('classes.edit', $class) }}">تعديل</a>
            @endif
        </div>
    </div>

    <div class="grid grid-2-1">
        <section class="card">
            <div class="card-head">
                <div>
                    <h3>تلاميذ القسم</h3>
                    <div class="sub">{{ $class->students->count() }} تلميذا مسجلا</div>
                </div>
            </div>
            @if ($class->students->isEmpty())
                <div class="table-empty">لا تلاميذ في هذا القسم بعد.</div>
            @else
                <div class="rows">
                    @foreach ($class->students as $student)
                        <div class="row">
                            <div class="row-main">
                                @include('partials.avatar', ['student' => $student, 'size' => 'avatar-sm'])
                                <div>
                                    <div class="title">{{ $student->name }}</div>
                                    <div class="sub">{{ $student->registration_no }}</div>
                                </div>
                            </div>
                            <div class="row-meta">
                                <span class="label">ولي الأمر</span>
                                {{ $student->guardian_name }}
                                <span class="ltr" style="display:inline-block">{{ $student->guardian_phone }}</span>
                            </div>
                            <div class="row-actions">
                                <a class="btn btn-sm" href="{{ route('students.show', $student) }}">الملف</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>المواد والمعاملات</h3>
                        <div class="sub">{{ $class->subjects->count() }} مادة</div>
                    </div>
                </div>
                @if ($class->subjects->isEmpty())
                    <div class="table-empty">لا مواد مسجلة لهذا القسم.</div>
                @else
                    <div class="list">
                        @foreach ($class->subjects->sortBy('name') as $subject)
                            <div class="list-item">
                                <div class="grow">
                                    <div class="title">{{ $subject->name }}</div>
                                    <div class="sub">المعامل: {{ rtrim(rtrim($subject->coefficient, '0'), '.') }}</div>
                                </div>
                                @if (auth()->user()->isAdmin())
                                    <div class="end">
                                        <form method="POST" action="{{ route('classes.subjects.destroy', [$class, $subject]) }}" onsubmit="return confirm('حذف المادة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-ghost" type="submit">حذف</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('classes.subjects.store', $class) }}" class="card-body" style="border-top:1px solid var(--border)">
                        @csrf
                        <div class="form-grid" style="gap:10px">
                            <div class="field">
                                <label for="subject_name">مادة جديدة</label>
                                <input id="subject_name" type="text" name="name" placeholder="التربية الفنية" required>
                            </div>
                            <div class="field">
                                <label for="coefficient">المعامل</label>
                                <input id="coefficient" type="number" name="coefficient" value="1" step="0.5" min="0.5" max="9" required class="ltr">
                            </div>
                        </div>
                        <button class="btn btn-sm btn-primary mt-16" type="submit">إضافة المادة</button>
                    </form>
                @endif
            </section>
        </div>
    </div>
@endsection
