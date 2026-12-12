@extends('layouts.app')

@section('title', 'إضافة تلميذ')
@section('heading', 'إضافة تلميذ')
@section('subheading', 'تسجيل تلميذ جديد في قسم')

@section('content')
    <div class="page-head">
        <div>
            <h2>تلميذ جديد</h2>
            <div class="sub">املأ معلومات التلميذ وولي أمره</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('students.index') }}">رجوع إلى اللائحة</a>
        </div>
    </div>

    <form method="POST" action="{{ route('students.store') }}" class="card">
        @csrf
        @include('students.form', ['submitLabel' => 'حفظ التلميذ'])
    </form>
@endsection
