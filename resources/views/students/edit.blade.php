@extends('layouts.app')

@section('title', 'تعديل تلميذ')
@section('heading', 'تعديل تلميذ')
@section('subheading', $student->name)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $student->name }}</h2>
            <div class="sub">رقم التسجيل {{ $student->registration_no }}</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('students.show', $student) }}">ملف التلميذ</a>
        </div>
    </div>

    <form method="POST" action="{{ route('students.update', $student) }}" class="card">
        @csrf
        @method('PUT')
        @include('students.form', ['submitLabel' => 'حفظ التعديلات'])
    </form>

    <div class="card mt-16">
        <div class="card-head">
            <div>
                <h3>حذف التلميذ</h3>
                <div class="sub">يحذف الملف مع سجلات الحضور والنقط والواجبات المرتبطة به.</div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('هل تريد حذف {{ $student->name }} نهائيا؟');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">حذف نهائي</button>
            </form>
        </div>
    </div>
@endsection
