@extends('layouts.app')

@section('title', 'الأقسام')
@section('heading', 'الأقسام')
@section('subheading', 'أقسام المؤسسة والأساتذة المسندون إليها')

@section('content')
    <div class="page-head">
        <div>
            <h2>الأقسام</h2>
            <div class="sub">{{ $classes->count() }} قسما · {{ $totalStudents }} تلميذا</div>
        </div>
        <div class="page-actions">
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('classes.create') }}">+ قسم جديد</a>
            @endif
        </div>
    </div>

    @if ($classes->isEmpty())
        <div class="card empty-state">
            <strong>لا توجد أقسام</strong>
            ابدأ بإنشاء قسم ثم أسند إليه أستاذا.
        </div>
    @else
        <div class="grid grid-3">
            @foreach ($classes as $class)
                <section class="card">
                    <div class="card-head">
                        <div>
                            <h3>{{ $class->name }}</h3>
                            <div class="sub">{{ $class->level }}</div>
                        </div>
                        <span class="badge badge-violet spacer">{{ $class->students_count }} تلميذا</span>
                    </div>
                    <div class="card-body">
                        <dl class="def-list" style="grid-template-columns:96px 1fr">
                            <dt>الأستاذ</dt>
                            <dd>{{ $class->teacher?->name ?? 'غير مسند' }}</dd>
                            <dt>القاعة</dt>
                            <dd>{{ $class->room ?? '—' }}</dd>
                            <dt>الطاقة</dt>
                            <dd>{{ $class->students_count }} / {{ $class->capacity }}</dd>
                        </dl>
                    </div>
                    <div class="form-actions" style="border-radius:0 0 var(--radius-lg) var(--radius-lg)">
                        <a class="btn btn-sm" href="{{ route('classes.show', $class) }}">التفاصيل</a>
                        <a class="btn btn-sm btn-ghost" href="{{ route('attendances.create', ['class' => $class->id]) }}">الحضور</a>
                        <a class="btn btn-sm btn-ghost" href="{{ route('grades.index', ['class' => $class->id]) }}">النقط</a>
                    </div>
                </section>
            @endforeach
        </div>
    @endif
@endsection
