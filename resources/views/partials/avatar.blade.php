@php($size = $size ?? '')
<span class="avatar {{ $size }}" aria-hidden="true">{{ $student->initials ?? mb_substr($student->name, 0, 1) }}</span>
