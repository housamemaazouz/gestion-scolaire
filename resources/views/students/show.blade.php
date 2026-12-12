@extends('layouts.app')

@section('title', 'ملف تلميذ')
@section('heading', 'ملف التلميذ')
@section('subheading', $student->name.' · '.$student->registration_no)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $student->name }}</h2>
            <div class="sub">{{ $student->schoolClass?->name }} — {{ $student->schoolClass?->level }}</div>
        </div>
        <div class="page-actions">
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('students.edit', $student) }}">تعديل الملف</a>
            @endif
            <a class="btn" href="{{ route('students.index') }}">اللائحة</a>
        </div>
    </div>

    <div class="grid grid-2-1">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>النقط والمعدل</h3>
                        <div class="sub">الدورة: {{ $terms[$term] ?? '' }}</div>
                    </div>
                    <form class="spacer" method="GET" action="{{ route('students.show', $student) }}">
                        <select name="term" onchange="this.form.submit()">
                            @foreach ($terms as $value => $label)
                                <option value="{{ $value }}" @selected($term === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if ($grades->isEmpty())
                    <div class="table-empty">لم تسجل نقط لهذا التلميذ في هذه الدورة.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>المادة</th>
                                    <th>المعامل</th>
                                    <th>النقطة /20</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grades as $grade)
                                    <tr>
                                        <td class="cell-strong">{{ $grade->subject->name }}</td>
                                        <td class="num">{{ rtrim(rtrim($grade->subject->coefficient, '0'), '.') }}</td>
                                        <td>
                                            @if ($grade->mark === null)
                                                <span class="badge badge-gray">غير مسجلة</span>
                                            @else
                                                <span class="badge {{ $grade->mark >= 10 ? 'badge-green' : 'badge-red' }}">{{ rtrim(rtrim($grade->mark, '0'), '.') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="cell-strong">المعدل العام</td>
                                    <td>
                                        @if ($average === null)
                                            <span class="badge badge-gray">—</span>
                                        @else
                                            <span class="avg {{ $average >= 12 ? 'good' : ($average >= 10 ? 'mid' : 'low') }}">{{ number_format($average, 2) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>آخر الغيابات</h3>
                        <div class="sub">أحدث ست حالات غياب</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('messages.index', ['class' => $student->class_id]) }}">رسالة لولي الأمر</a>
                </div>
                @if ($lastAbsences->isEmpty())
                    <div class="table-empty">لا غيابات مسجلة. ممتاز.</div>
                @else
                    <div class="list">
                        @foreach ($lastAbsences as $attendance)
                            <div class="list-item">
                                <div class="grow">
                                    <div class="title">{{ $attendance->date->locale('ar')->translatedFormat('l j F Y') }}</div>
                                    <div class="sub">{{ $attendance->reason ?: 'بدون عذر مسجل' }}</div>
                                </div>
                                <div class="end">
                                    <span class="badge {{ $attendance->status === 'absent' ? 'badge-red' : 'badge-amber' }}">{{ $attendance->status_label }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-body">
                    <div style="display:flex; gap:14px; align-items:center; margin-bottom:14px">
                        <span class="avatar avatar-lg">{{ $student->initials }}</span>
                        <div>
                            <div class="cell-strong" style="font-size:15px">{{ $student->name }}</div>
                            <div class="cell-sub">{{ $student->gender_label }} · {{ $student->status_label }}</div>
                        </div>
                    </div>
                    <dl class="def-list">
                        <dt>رقم التسجيل</dt>
                        <dd>{{ $student->registration_no }}</dd>
                        <dt>القسم</dt>
                        <dd>{{ $student->schoolClass?->name }} — {{ $student->schoolClass?->level }}</dd>
                        <dt>تاريخ الميلاد</dt>
                        <dd>{{ $student->birth_date?->format('d/m/Y') ?? '—' }}</dd>
                        <dt>ولي الأمر</dt>
                        <dd>{{ $student->guardian_name }} ({{ $student->guardian_relation ?? '—' }})</dd>
                        <dt>الهاتف</dt>
                        <dd class="ltr" style="text-align:right">{{ $student->guardian_phone }}</dd>
                        @if ($student->notes)
                            <dt>ملاحظات</dt>
                            <dd>{{ $student->notes }}</dd>
                        @endif
                    </dl>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>حضور هذا الشهر</h3>
                        <div class="sub">{{ now()->locale('ar')->translatedFormat('F Y') }}</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="stat-inline" style="gap:22px">
                        <span>حاضر: <b>{{ $attendanceSummary['present'] }}</b></span>
                        <span>غائب: <b>{{ $attendanceSummary['absent'] }}</b></span>
                        <span>بعذر: <b>{{ $attendanceSummary['excused'] }}</b></span>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>الواجبات الشهرية</h3>
                        <div class="sub">آخر ستة أشهر</div>
                    </div>
                </div>
                @if ($fees->isEmpty())
                    <div class="table-empty">لا واجبات مسجلة.</div>
                @else
                    <div class="list">
                        @foreach ($fees as $fee)
                            <div class="list-item">
                                <div class="grow">
                                    <div class="title">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $fee->month)->locale('ar')->translatedFormat('F Y') }}</div>
                                    <div class="sub">{{ number_format($fee->amount, 0, '.', ',') }} {{ config('school.currency') }}</div>
                                </div>
                                <div class="end">
                                    <span class="badge {{ $fee->is_paid ? 'badge-green' : 'badge-amber' }}">{{ $fee->is_paid ? 'مؤدى' : 'غير مؤدى' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
