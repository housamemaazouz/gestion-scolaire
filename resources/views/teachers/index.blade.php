@extends('layouts.app')

@section('title', 'الأساتذة والحسابات')
@section('heading', 'الأساتذة والحسابات')
@section('subheading', 'حسابات الدخول إلى النظام')

@section('content')
    <div class="page-head">
        <div>
            <h2>الحسابات</h2>
            <div class="sub">{{ $teachers->count() }} حسابا · {{ $classesCount }} قسما</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('teachers.create') }}">+ حساب جديد</a>
        </div>
    </div>

    <section class="card">
        <div class="rows">
            @foreach ($teachers as $teacher)
                <div class="row">
                    <div class="row-main">
                        <span class="avatar avatar-sm">{{ mb_substr($teacher->name, 0, 1) }}</span>
                        <div>
                            <div class="title">{{ $teacher->name }}</div>
                            <div class="sub ltr" style="text-align:start">{{ $teacher->email }}</div>
                        </div>
                    </div>
                    <div class="row-meta">
                        <span class="label">الدور</span>
                        <span class="badge {{ $teacher->isAdmin() ? 'badge-violet' : 'badge-blue' }}">{{ $teacher->role_label }}</span>
                    </div>
                    <div class="row-meta">
                        <span class="label">الأقسام</span>
                        {{ $teacher->school_classes_count }} قسم
                    </div>
                    <div class="row-end">
                        <span class="badge {{ $teacher->is_active ? 'badge-green' : 'badge-gray' }}">{{ $teacher->is_active ? 'نشط' : 'موقوف' }}</span>
                        <a class="btn btn-sm" href="{{ route('teachers.edit', $teacher) }}">تعديل</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
