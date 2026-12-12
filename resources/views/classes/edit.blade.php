@extends('layouts.app')

@section('title', 'تعديل قسم')
@section('heading', 'تعديل قسم')
@section('subheading', $class->name.' — '.$class->level)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $class->name }} — {{ $class->level }}</h2>
            <div class="sub">تعديل معلومات القسم</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('classes.show', $class) }}">تفاصيل القسم</a>
        </div>
    </div>

    <form method="POST" action="{{ route('classes.update', $class) }}" class="card">
        @csrf
        @method('PUT')
        @include('classes.form', ['submitLabel' => 'حفظ التعديلات'])
    </form>

    <div class="card mt-16">
        <div class="card-head">
            <div>
                <h3>حذف القسم</h3>
                <div class="sub">لا يمكن حذف قسم به تلاميذ.</div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('classes.destroy', $class) }}" onsubmit="return confirm('حذف هذا القسم؟');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">حذف القسم</button>
            </form>
        </div>
    </div>
@endsection
