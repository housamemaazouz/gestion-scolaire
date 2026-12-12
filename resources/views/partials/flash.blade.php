@foreach (['success' => 'alert-success', 'error' => 'alert-error', 'warning' => 'alert-warning'] as $key => $class)
    @if (session($key))
        <div class="alert {{ $class }}" role="status">
            @if ($key === 'error')
                <strong>تعذر تنفيذ العملية</strong>
            @elseif ($key === 'warning')
                <strong>تنبيه</strong>
            @endif
            <span>{{ session($key) }}</span>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>تحقق من البيانات</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
