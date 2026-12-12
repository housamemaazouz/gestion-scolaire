@extends('layouts.app')

@section('title', 'الحضور والغياب')
@section('heading', 'الحضور والغياب')
@section('subheading', 'سجل الحصص المسجلة حسب القسم والتاريخ')

@section('content')
    <div class="page-head">
        <div>
            <h2>سجل الحضور</h2>
            <div class="sub">اختر قسما وتاريخا لتسجيل الحضور، أو راجع حصة سابقة</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('attendances.create') }}">تسجيل حضور</a>
        </div>
    </div>

    <section class="card">
        <form class="filters" method="GET" action="{{ route('attendances.index') }}">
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
                <label for="from">من تاريخ</label>
                <input id="from" type="date" name="from" value="{{ request('from') }}" class="ltr">
            </div>
            <div class="field">
                <label for="to">إلى تاريخ</label>
                <input id="to" type="date" name="to" value="{{ request('to') }}" class="ltr">
            </div>
            <button class="btn btn-primary" type="submit">تصفية</button>
            @if (request()->hasAny(['class', 'from', 'to']))
                <a class="btn btn-ghost" href="{{ route('attendances.index') }}">مسح</a>
            @endif
        </form>

        @if ($sessions->isEmpty())
            <div class="empty-state">
                <strong>لا حصص مسجلة</strong>
                ابدأ بتسجيل حضور قسم من زر «تسجيل حضور».
            </div>
        @else
            <div class="rows">
                @foreach ($sessions as $session)
                    <div class="row">
                        <div class="row-main">
                            <span class="avatar avatar-sm">{{ mb_substr($session->class_name, -1) }}</span>
                            <div>
                                <div class="title">{{ $session->class_name }} — {{ $session->class_level }}</div>
                                <div class="sub">{{ \Illuminate\Support\Carbon::parse($session->date)->locale('ar')->translatedFormat('l j F Y') }}</div>
                            </div>
                        </div>
                        <div class="row-meta">
                            <span class="label">الحضور</span>
                            <span class="badge badge-green">{{ $session->present_count }} حاضر</span>
                            <span class="badge badge-red">{{ $session->absent_count }} غائب</span>
                            <span class="badge badge-amber">{{ $session->excused_count }} بعذر</span>
                        </div>
                        <div class="row-actions">
                            <a class="btn btn-sm" href="{{ route('attendances.create', ['class' => $session->class_id, 'date' => $session->date]) }}">تعديل</a>
                            <a class="btn btn-sm btn-ghost" href="{{ route('messages.index', ['class' => $session->class_id, 'date' => $session->date]) }}">رسالة</a>
                        </div>
                    </div>
                @endforeach
            </div>
            @include('partials.pagination', ['paginator' => $sessions])
        @endif
    </section>
@endsection
