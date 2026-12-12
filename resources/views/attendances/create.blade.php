@extends('layouts.app')

@section('title', 'تسجيل الحضور')
@section('heading', 'تسجيل الحضور')
@section('subheading', 'اختر القسم والتاريخ ثم سجل حالة كل تلميذ')

@section('content')
    <div class="page-head">
        <div>
            <h2>تسجيل الحضور</h2>
            <div class="sub">الحفظ يحدث لكل القسم دفعة واحدة</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('attendances.index') }}">السجل</a>
            @if ($class)
                <a class="btn" href="{{ route('messages.index', ['class' => $class->id, 'date' => $date->format('Y-m-d')]) }}">رسالة الأولياء</a>
            @endif
        </div>
    </div>

    <section class="card mb-16">
        <form class="filters" method="GET" action="{{ route('attendances.create') }}">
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
            <button class="btn btn-primary" type="submit">عرض اللائحة</button>
        </form>
    </section>

    @if (! $class)
        <div class="card empty-state">
            <strong>لا قسم متاح</strong>
            أضف قسما أولا من صفحة الأقسام.
        </div>
    @elseif ($students->isEmpty())
        <div class="card empty-state">
            <strong>لا تلاميذ في هذا القسم</strong>
            أضف تلاميذ إلى القسم {{ $class->name }} لتسجيل حضورهم.
        </div>
    @else
        <form method="POST" action="{{ route('attendances.store') }}" class="card">
            @csrf
            <input type="hidden" name="class_id" value="{{ $class->id }}">
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

            <div class="card-head">
                <div>
                    <h3>{{ $class->name }} — {{ $class->level }}</h3>
                    <div class="sub">{{ $date->locale('ar')->translatedFormat('l j F Y') }} · {{ $students->count() }} تلميذا</div>
                </div>
                <button type="button" class="btn btn-sm btn-success spacer" data-mark-all>تعليم الجميع حاضرين</button>
            </div>

            @foreach ($students as $student)
                @php($saved = $existing->get($student->id))
                @php($current = old('statuses.'.$student->id, $saved?->status ?? 'present'))
                <div class="att-row">
                    <div class="person">
                        @include('partials.avatar', ['student' => $student, 'size' => 'avatar-sm'])
                        <div>
                            <div class="name">{{ $student->name }}</div>
                            <div class="sub">{{ $student->registration_no }}</div>
                        </div>
                    </div>
                    <div class="seg">
                        @foreach (['present' => 'حاضر', 'absent' => 'غائب', 'excused' => 'بعذر'] as $value => $label)
                            <label>
                                <input type="radio" name="statuses[{{ $student->id }}]" value="{{ $value }}" @checked($current === $value)>
                                <span class="{{ $value }}">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="reason" @if ($current !== 'excused') hidden @endif>
                        <input type="text" name="reasons[{{ $student->id }}]" value="{{ old('reasons.'.$student->id, $saved?->reason) }}" placeholder="سبب الغياب (مرض، موعد طبي…)">
                    </div>
                </div>
            @endforeach

            <div class="form-actions">
                <a class="btn btn-ghost" href="{{ route('attendances.index') }}">إلغاء</a>
                <button class="btn btn-primary" type="submit">حفظ الحضور</button>
            </div>
        </form>
    @endif
@endsection
