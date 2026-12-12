@extends('layouts.app')

@section('title', 'النقط')
@section('heading', 'النقط والمعدلات')
@section('subheading', 'إدخال نقط مادة لكل تلاميذ القسم في دورة واحدة')

@section('content')
    <div class="page-head">
        <div>
            <h2>إدخال النقط</h2>
            <div class="sub">النقطة من 20، ويمكن تركها فارغة إذا لم تصحح بعد</div>
        </div>
    </div>

    <section class="card mb-16">
        <form class="filters" method="GET" action="{{ route('grades.index') }}">
            <div class="field grow">
                <label for="class">القسم</label>
                <select id="class" name="class" onchange="this.form.submit()">
                    @foreach ($classes as $item)
                        <option value="{{ $item->id }}" @selected($class && $class->id === $item->id)>{{ $item->name }} — {{ $item->level }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="subject">المادة</label>
                <select id="subject" name="subject" onchange="this.form.submit()">
                    @foreach ($subjects as $item)
                        <option value="{{ $item->id }}" @selected($subject && $subject->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="term">الدورة</label>
                <select id="term" name="term" onchange="this.form.submit()">
                    @foreach ($terms as $value => $label)
                        <option value="{{ $value }}" @selected($term === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </section>

    @if (! $class || ! $subject)
        <div class="card empty-state">
            <strong>لا توجد مواد</strong>
            أضف مواد إلى القسم من صفحة تفاصيل القسم قبل إدخال النقط.
        </div>
    @elseif ($students->isEmpty())
        <div class="card empty-state">
            <strong>لا تلاميذ في هذا القسم</strong>
        </div>
    @else
        <form method="POST" action="{{ route('grades.store') }}" class="card">
            @csrf
            <input type="hidden" name="class_id" value="{{ $class->id }}">
            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
            <input type="hidden" name="term" value="{{ $term }}">

            <div class="card-head">
                <div>
                    <h3>{{ $subject->name }} · {{ $class->name }} — {{ $class->level }}</h3>
                    <div class="sub">{{ $terms[$term] }} · المعامل {{ rtrim(rtrim($subject->coefficient, '0'), '.') }}</div>
                </div>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>التلميذ</th>
                            <th class="hide-sm">رقم التسجيل</th>
                            <th>النقطة /20</th>
                            <th>معدل الدورة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            @php($grade = $marks->get($student->id))
                            @php($avg = $averages->get($student->id))
                            <tr>
                                <td>
                                    <div class="person">
                                        @include('partials.avatar', ['student' => $student, 'size' => 'avatar-sm'])
                                        <span class="name">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td class="nowrap hide-sm">{{ $student->registration_no }}</td>
                                <td>
                                    <input class="mark-input" type="number" step="0.25" min="0" max="20"
                                           name="marks[{{ $student->id }}]"
                                           value="{{ old('marks.'.$student->id, $grade?->mark === null ? '' : rtrim(rtrim((string) $grade?->mark, '0'), '.')) }}"
                                           placeholder="—">
                                </td>
                                <td>
                                    @if ($avg === null)
                                        <span class="badge badge-gray">—</span>
                                    @else
                                        <span class="avg {{ $avg >= 12 ? 'good' : ($avg >= 10 ? 'mid' : 'low') }}">{{ number_format($avg, 2) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost" href="{{ route('classes.show', $class) }}">تفاصيل القسم</a>
                <button class="btn btn-primary" type="submit">حفظ النقط</button>
            </div>
        </form>
    @endif
@endsection
