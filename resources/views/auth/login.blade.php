@extends('layouts.guest')

@section('title', 'الدخول')

@section('content')
<div class="login-shell">
    <section class="login-brand">
        <div class="brand">
            <span class="brand-mark">م</span>
            <span class="brand-text">
                <strong>{{ config('school.name') }}</strong>
                <span>{{ config('school.tagline') }} · {{ config('school.city') }}</span>
            </span>
        </div>

        <div>
            <h2>تسيير المؤسسة التعليمية<br>في مكان واحد.</h2>
            <p>التلاميذ، الأقسام، الحضور، النقط، والواجبات الشهرية، مع رسائل جاهزة لأولياء التلاميذ.</p>
        </div>

        <div class="login-features">
            <div class="login-feature"><span class="tick">✓</span><span>لائحة التلاميذ مع اسم الولي ورقم هاتفه، وتصفية حسب القسم.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>تسجيل الحضور والغياب في دقيقة واحدة لكل قسم.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>نقط كل مادة وكل دورة، ومعدل التلميذ محسوب تلقائيا.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>واجبات شهرية مع لائحة غير المؤدى في كل شهر.</span></div>
            <div class="login-feature"><span class="tick">✓</span><span>رسالة حضور جاهزة للنسخ إلى واتساب أولياء القسم.</span></div>
        </div>

        <div class="foot">© {{ now()->year }} {{ config('school.name') }} — نظام داخلي لتسيير المؤسسة.</div>
    </section>

    <section class="login-form">
        <div class="login-card">
            <div>
                <h1>الدخول إلى الحساب</h1>
                <p class="sub">استعمل البريد الإلكتروني وكلمة المرور التي سلمتها لك الإدارة.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>تعذر الدخول</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="stack" style="gap:14px">
                @csrf
                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@madrasa.test') }}" required autofocus autocomplete="username" class="ltr @error('email') has-error @enderror">
                </div>
                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="ltr @error('password') has-error @enderror">
                </div>
                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1">
                    تذكرني على هذا الجهاز
                </label>
                <button type="submit" class="btn btn-primary btn-block">دخول</button>
            </form>

            <div class="demo-box">
                <span><strong>حسابات العرض التجريبي</strong></span>
                <span>مدير المؤسسة: <code>admin@madrasa.test</code> / <code>password</code></span>
                <span>أستاذة: <code>teacher1@madrasa.test</code> / <code>password</code></span>
            </div>
        </div>
    </section>
</div>
@endsection
