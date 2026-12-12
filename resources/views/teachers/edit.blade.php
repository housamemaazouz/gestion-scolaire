@extends('layouts.app')

@section('title', 'تعديل حساب')
@section('heading', 'تعديل حساب')
@section('subheading', $teacher->name)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $teacher->name }}</h2>
            <div class="sub">{{ $teacher->email }} · {{ $teacher->role_label }}</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('teachers.index') }}">رجوع</a>
        </div>
    </div>

    <form method="POST" action="{{ route('teachers.update', $teacher) }}" class="card">
        @csrf
        @method('PUT')
        @include('teachers.form', ['submitLabel' => 'حفظ التعديلات'])
    </form>

    <div class="card mt-16">
        <div class="card-head">
            <div>
                <h3>حذف الحساب</h3>
                <div class="sub">لا يمكن حذف حساب مسند إليه قسم.</div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('حذف هذا الحساب؟');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">حذف الحساب</button>
            </form>
        </div>
    </div>
@endsection
