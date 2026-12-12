@extends('layouts.app')

@section('title', 'حساب جديد')
@section('heading', 'حساب جديد')
@section('subheading', 'إضافة أستاذ أو مدير')

@section('content')
    <div class="page-head">
        <div>
            <h2>حساب جديد</h2>
            <div class="sub">سلم بيانات الدخول للأستاذ بعد الإنشاء</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('teachers.index') }}">رجوع</a>
        </div>
    </div>

    <form method="POST" action="{{ route('teachers.store') }}" class="card">
        @csrf
        @include('teachers.form', ['submitLabel' => 'إنشاء الحساب'])
    </form>
@endsection
