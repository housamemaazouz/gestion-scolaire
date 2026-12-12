<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /** يمنع غير المدير من الوصول إلى صفحات التسيير. */
    protected function authorizeAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->isAdmin(), 403, 'هذه الصفحة مخصصة لمدير المؤسسة.');
    }
}
