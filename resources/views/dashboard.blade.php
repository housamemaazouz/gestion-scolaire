@extends('layouts.app')

@section('title', 'لوحة التحكم')
@section('heading', 'لوحة التحكم')
@section('subheading', 'أرقام المؤسسة في لمحة · '.config('school.academic_year'))

@section('content')
    <div class="grid grid-4 mb-16">
        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z"/></svg></span>
                <span class="kpi-label">التلاميذ المسجلون</span>
            </div>
            <span class="kpi-value">{{ number_format($stats['students'], 0, '.', ',') }}</span>
            <span class="kpi-foot">موزعون على {{ $stats['classes'] }} أقسام</span>
        </div>

        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon blue"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15"/></svg></span>
                <span class="kpi-label">الأقسام</span>
            </div>
            <span class="kpi-value">{{ $stats['classes'] }}</span>
            <span class="kpi-foot">{{ $stats['sessions_today'] }} قسم سجل حضوره اليوم</span>
        </div>

        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon red"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M12 3.75a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/></svg></span>
                <span class="kpi-label">غيابات هذا الأسبوع</span>
            </div>
            <span class="kpi-value">{{ $stats['absences_week'] }}</span>
            <span class="kpi-foot">{{ $stats['excused_week'] }} غياب بعذر · من {{ $weekRange[0]->locale('ar')->translatedFormat('j F') }}</span>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="card kpi">
                <div class="kpi-top">
                    <span class="kpi-icon amber"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                    <span class="kpi-label">واجبات غير مؤداة</span>
                </div>
                <span class="kpi-value">{{ $stats['unpaid_count'] }}</span>
                <span class="kpi-foot">{{ number_format($stats['unpaid_amount'], 0, '.', ',') }} {{ config('school.currency') }} · {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('ar')->translatedFormat('F Y') }}</span>
            </div>
        @else
            <div class="card kpi">
                <div class="kpi-top">
                    <span class="kpi-icon green"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                    <span class="kpi-label">حاضرون اليوم</span>
                </div>
                <span class="kpi-value">{{ $stats['present_today'] }}</span>
                <span class="kpi-foot">في أقسامك</span>
            </div>
        @endif
    </div>

    <div class="grid grid-2-1">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>آخر عمليات تسجيل الحضور</h3>
                        <div class="sub">آخر ست حصص مسجلة في المؤسسة</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('attendances.index') }}">كل السجلات</a>
                </div>
                @if ($recentSessions->isEmpty())
                    <div class="table-empty">لم يسجل أي حضور بعد.</div>
                @else
                    <div class="rows">
                        @foreach ($recentSessions as $session)
                            <div class="row">
                                <div class="row-main">
                                    <span class="avatar avatar-sm">{{ mb_substr($session->class_name, -1) }}</span>
                                    <div>
                                        <div class="title">{{ $session->class_name }} — {{ $session->class_level }}</div>
                                        <div class="sub">{{ \Illuminate\Support\Carbon::parse($session->date)->locale('ar')->translatedFormat('l j F Y') }}</div>
                                    </div>
                                </div>
                                <div class="row-meta">
                                    <span class="badge badge-green">{{ $session->present_count }} حاضر</span>
                                    <span class="badge badge-red">{{ $session->absent_count }} غائب</span>
                                    <span class="badge badge-amber">{{ $session->excused_count }} بعذر</span>
                                </div>
                                <div class="row-actions">
                                    <a class="btn btn-sm" href="{{ route('attendances.create', ['class' => $session->class_id, 'date' => $session->date]) }}">فتح</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>أكثر التلاميذ غيابا هذا الأسبوع</h3>
                        <div class="sub">بدون عذر، من {{ $weekRange[0]->locale('ar')->translatedFormat('j F') }} إلى {{ $weekRange[1]->locale('ar')->translatedFormat('j F') }}</div>
                    </div>
                </div>
                @if ($topAbsent->isEmpty())
                    <div class="table-empty">لا غيابات غير مبررة هذا الأسبوع.</div>
                @else
                    <div class="list">
                        @foreach ($topAbsent as $student)
                            <div class="list-item">
                                @include('partials.avatar', ['student' => $student, 'size' => 'avatar-sm'])
                                <div class="grow">
                                    <div class="title">{{ $student->name }}</div>
                                    <div class="sub">{{ $student->schoolClass?->name }} · {{ $student->schoolClass?->level }}</div>
                                </div>
                                <div class="end">
                                    <span class="badge badge-red">{{ $student->absences_count }} غياب</span>
                                    <div class="sub"><a href="{{ route('students.show', $student) }}">الملف</a></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>التلاميذ حسب القسم</h3>
                        <div class="sub">{{ $stats['students'] }} تلميذا مسجلا</div>
                    </div>
                    <a class="btn btn-sm btn-ghost spacer" href="{{ route('classes.index') }}">الأقسام</a>
                </div>
                <div class="card-body">
                    <div class="bar-list">
                        @foreach ($classes as $class)
                            <div class="bar-row">
                                <span class="nowrap" title="{{ $class->name }} — {{ $class->level }}">{{ $class->name }} — {{ $class->level }}</span>
                                <span class="bar-track"><span class="bar-fill" style="width: {{ round(($class->students_count / $maxClass) * 100) }}%"></span></span>
                                <span class="bar-value">{{ $class->students_count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            @if (auth()->user()->isAdmin())
                <section class="card">
                    <div class="card-head">
                        <div>
                            <h3>غير المؤدى هذا الشهر</h3>
                            <div class="sub">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('ar')->translatedFormat('F Y') }}</div>
                        </div>
                        <a class="btn btn-sm spacer" href="{{ route('fees.index', ['status' => 'unpaid']) }}">اللائحة</a>
                    </div>
                    @if ($unpaidPreview->isEmpty())
                        <div class="table-empty">كل الواجبات مؤداة هذا الشهر.</div>
                    @else
                        <div class="list">
                            @foreach ($unpaidPreview as $fee)
                                <div class="list-item">
                                    <div class="grow">
                                        <div class="title">{{ $fee->student->name }}</div>
                                        <div class="sub">{{ $fee->student->schoolClass?->name }} · ولي الأمر: {{ $fee->student->guardian_name }}</div>
                                    </div>
                                    <div class="end">
                                        <span class="badge badge-amber">{{ number_format($fee->amount, 0, '.', ',') }} {{ config('school.currency') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>اختصارات</h3>
                        <div class="sub">أكثر ما يستعمله المدير والأستاذ</div>
                    </div>
                </div>
                <div class="card-body stack" style="gap:8px">
                    <a class="btn btn-primary btn-block" href="{{ route('attendances.create') }}">تسجيل حضور قسم</a>
                    <a class="btn btn-block" href="{{ route('messages.index') }}">رسالة أولياء قسم</a>
                    <a class="btn btn-block" href="{{ route('grades.index') }}">إدخال النقط</a>
                    @if (auth()->user()->isAdmin())
                        <a class="btn btn-block" href="{{ route('students.create') }}">إضافة تلميذ جديد</a>
                    @endif
                </div>
            </section>
        </div>
    </div>
@endsection
