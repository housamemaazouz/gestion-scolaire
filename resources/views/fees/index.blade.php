@extends('layouts.app')

@section('title', 'الواجبات الشهرية')
@section('heading', 'الواجبات الشهرية')
@section('subheading', 'متابعة أداء واجبات التلاميذ شهرا بشهر')

@section('content')
    <div class="page-head">
        <div>
            <h2>الواجبات الشهرية</h2>
            <div class="sub">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('ar')->translatedFormat('F Y') }} · {{ $summary['total'] }} واجبا مسجلا</div>
        </div>
        <div class="page-actions">
            <form method="POST" action="{{ route('fees.generate') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <button class="btn btn-primary" type="submit">إنشاء واجبات الشهر</button>
            </form>
        </div>
    </div>

    <div class="grid grid-4 mb-16">
        <div class="card kpi">
            <div class="kpi-top"><span class="kpi-icon green"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg></span><span class="kpi-label">مؤدى</span></div>
            <span class="kpi-value">{{ $summary['paid'] }}</span>
            <span class="kpi-foot">{{ number_format($summary['collected'], 0, '.', ',') }} {{ config('school.currency') }} محصلة</span>
        </div>
        <div class="card kpi">
            <div class="kpi-top"><span class="kpi-icon amber"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M12 3.75a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z"/></svg></span><span class="kpi-label">غير مؤدى</span></div>
            <span class="kpi-value">{{ $summary['unpaid'] }}</span>
            <span class="kpi-foot">{{ number_format($summary['due'], 0, '.', ',') }} {{ config('school.currency') }} متبقية</span>
        </div>
        <div class="card kpi">
            <div class="kpi-top"><span class="kpi-icon blue"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 12h7.5m-7.5 5.25h4.5M6 3.75h12A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75Z"/></svg></span><span class="kpi-label">واجبات مسجلة</span></div>
            <span class="kpi-value">{{ $summary['total'] }}</span>
            <span class="kpi-foot">{{ $summary['missing'] }} تلميذا بدون واجب هذا الشهر</span>
        </div>
        <div class="card kpi">
            <div class="kpi-top"><span class="kpi-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33"/></svg></span><span class="kpi-label">المبلغ الشهري</span></div>
            <span class="kpi-value">{{ number_format((float) config('school.monthly_fee'), 0, '.', ',') }}</span>
            <span class="kpi-foot">{{ config('school.currency') }} لكل تلميذ</span>
        </div>
    </div>

    <section class="card">
        <form class="filters" method="GET" action="{{ route('fees.index') }}">
            <div class="field">
                <label for="month">الشهر</label>
                <select id="month" name="month" onchange="this.form.submit()">
                    @for ($i = 0; $i < 12; $i++)
                        @php($m = \Illuminate\Support\Carbon::now()->startOfMonth()->subMonths($i))
                        <option value="{{ $m->format('Y-m') }}" @selected($month === $m->format('Y-m'))>{{ $m->locale('ar')->translatedFormat('F Y') }}</option>
                    @endfor
                </select>
            </div>
            <div class="field">
                <label for="status">الحالة</label>
                <select id="status" name="status" onchange="this.form.submit()">
                    <option value="">الكل</option>
                    <option value="unpaid" @selected(request('status') === 'unpaid')>غير مؤدى</option>
                    <option value="paid" @selected(request('status') === 'paid')>مؤدى</option>
                </select>
            </div>
            <div class="field">
                <label for="class">القسم</label>
                <select id="class" name="class" onchange="this.form.submit()">
                    <option value="">كل الأقسام</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((int) request('class') === $class->id)>{{ $class->name }} — {{ $class->level }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary" type="submit">تصفية</button>
            @if (request()->hasAny(['status', 'class']))
                <a class="btn btn-ghost" href="{{ route('fees.index', ['month' => $month]) }}">مسح</a>
            @endif
        </form>

        @if ($fees->isEmpty())
            <div class="empty-state">
                <strong>لا واجبات لهذا الشهر</strong>
                استعمل زر «إنشاء واجبات الشهر» لتسجيلها لكل التلاميذ المسجلين.
            </div>
        @else
            <div class="rows">
                @foreach ($fees as $fee)
                    <div class="row">
                        <div class="row-main">
                            @include('partials.avatar', ['student' => $fee->student, 'size' => 'avatar-sm'])
                            <div>
                                <div class="title">{{ $fee->student->name }}</div>
                                <div class="sub">{{ $fee->student->schoolClass?->name }} — {{ $fee->student->schoolClass?->level }}</div>
                            </div>
                        </div>
                        <div class="row-meta">
                            <span class="label">ولي الأمر</span>
                            {{ $fee->student->guardian_name }}
                            <span class="ltr" style="display:inline-block">{{ $fee->student->guardian_phone }}</span>
                        </div>
                        <div class="row-meta">
                            <span class="label">المبلغ ({{ config('school.currency') }})</span>
                            <form method="POST" action="{{ route('fees.update', $fee) }}" style="display:flex; gap:6px; align-items:center">
                                @csrf
                                @method('PUT')
                                <input type="number" name="amount" value="{{ (int) $fee->amount }}" min="0" max="99999" step="10" style="width:92px" class="ltr">
                                <button class="btn btn-sm btn-ghost" type="submit">تعديل</button>
                            </form>
                        </div>
                        <div class="row-end">
                            <span class="badge {{ $fee->is_paid ? 'badge-green' : 'badge-amber' }}">{{ $fee->is_paid ? 'مؤدى' : 'غير مؤدى' }}</span>
                            @if ($fee->is_paid)
                                <span class="small muted nowrap">{{ $fee->paid_at?->locale('ar')->translatedFormat('j F') }}</span>
                            @endif
                            <form method="POST" action="{{ route('fees.toggle', $fee) }}">
                                @csrf
                                <button class="btn btn-sm {{ $fee->is_paid ? '' : 'btn-success' }}" type="submit">{{ $fee->is_paid ? 'إلغاء الأداء' : 'تسجيل الأداء' }}</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            @include('partials.pagination', ['paginator' => $fees])
        @endif
    </section>
@endsection
