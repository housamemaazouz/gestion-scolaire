@extends('layouts.app')

@section('title', 'قسم جديد')
@section('heading', 'قسم جديد')
@section('subheading', 'إنشاء قسم وإسناده إلى أستاذ')

@section('content')
    <div class="page-head">
        <div>
            <h2>قسم جديد</h2>
            <div class="sub">حدد الاسم والمستوى والأستاذ المسؤول</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('classes.index') }}">رجوع</a>
        </div>
    </div>

    <form method="POST" action="{{ route('classes.store') }}" class="card">
        @csrf
        @include('classes.form', ['submitLabel' => 'إنشاء القسم'])
    </form>
@endsection
