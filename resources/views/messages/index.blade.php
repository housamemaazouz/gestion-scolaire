@extends('layouts.app')

@section('title', 'رسائل الأولياء')
@section('heading', 'رسائل الأولياء')
@section('subheading', 'ملخص الحضور جاهز للنسخ إلى واتساب')

@section('content')
    <div class="page-head">
        <div>
            <h2>رسالة أولياء القسم</h2>
            <div class="sub">اختر القسم والتاريخ، ثم انسخ النص وأرسله في مجموعة واتساب</div>
        </div>
    </div>

    <section class="card mb-16">
        <form class="filters" method="GET" action="{{ route('messages.index') }}">
            <div class="field grow">
                <label for="class">القسم</label>
                <select id="class" name="class" onchange="this.form.submit()">
                    @foreach ($classes as $item)
                        <option value="{{ $item->id }}" @selected($class && $class->id === $item->id)>{{ $item->name }} — {{ $item->level }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="date">التاريخ</label>
                <input id="date" type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="ltr">
            </div>
            <button class="btn btn-primary" type="submit">توليد الرسالة</button>
        </form>
    </section>

    @if (! $class)
        <div class="card empty-state">
            <strong>لا قسم متاح</strong>
        </div>
    @elseif (! $message)
        <div class="card empty-state">
            <strong>لا حضور مسجل لهذا اليوم</strong>
            سجل حضور قسم {{ $class->name }} بتاريخ {{ $date->locale('ar')->translatedFormat('j F Y') }} أولا، ثم عد إلى هذه الصفحة.
            <div class="mt-16">
                <a class="btn btn-primary" href="{{ route('attendances.create', ['class' => $class->id, 'date' => $date->format('Y-m-d')]) }}">تسجيل الحضور</a>
            </div>
        </div>
    @else
        <div class="grid grid-2-1">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>النص الجاهز</h3>
                        <div class="sub">{{ $class->name }} — {{ $class->level }} · {{ $date->locale('ar')->translatedFormat('l j F Y') }}</div>
                    </div>
                </div>
                <div class="card-body">
                    <textarea class="message-box" data-message-box readonly>{{ $message }}</textarea>
                    <div class="copy-row mt-16">
                        <button class="btn btn-primary" type="button" data-copy-message>نسخ النص</button>
                        <a class="btn" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($message) }}">فتح في واتساب</a>
                        <span class="small muted">لا حاجة لأي خدمة رسائل مدفوعة.</span>
                    </div>
                </div>
            </section>

            <div class="stack">
                <section class="card">
                    <div class="card-head">
                        <div>
                            <h3>ملخص اليوم</h3>
                            <div class="sub">{{ $attendances->count() }} من {{ $activeStudents }} تلميذا مسجلا</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="stat-inline" style="gap:20px">
                            <span>حاضر: <b>{{ $attendances->where('status', 'present')->count() }}</b></span>
                            <span>غائب: <b>{{ $attendances->where('status', 'absent')->count() }}</b></span>
                            <span>بعذر: <b>{{ $attendances->where('status', 'excused')->count() }}</b></span>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <div class="card-head">
                        <div>
                            <h3>الغائبون</h3>
                            <div class="sub">مع أرقام هواتف الأولياء</div>
                        </div>
                    </div>
                    @php($absents = $attendances->whereIn('status', ['absent', 'excused']))
                    @if ($absents->isEmpty())
                        <div class="table-empty">لا غائبين في هذا اليوم.</div>
                    @else
                        <div class="list">
                            @foreach ($absents as $attendance)
                                <div class="list-item">
                                    @include('partials.avatar', ['student' => $attendance->student, 'size' => 'avatar-sm'])
                                    <div class="grow">
                                        <div class="title">{{ $attendance->student->name }}</div>
                                        <div class="sub">
                                            {{ $attendance->status_label }}@if ($attendance->reason) — {{ $attendance->reason }}@endif
                                        </div>
                                    </div>
                                    <div class="end">
                                        <div class="small ltr" style="text-align:left">{{ $attendance->student->guardian_phone }}</div>
                                        <div class="sub">{{ $attendance->student->guardian_name }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    @endif
@endsection
