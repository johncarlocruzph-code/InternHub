@props(['status'])

@php
    $key = in_array($status, ['pending', 'approved', 'rejected'], true) ? $status : 'pending';
@endphp

<span class="badge badge-{{ $key }}">{{ ucfirst($key) }}</span>
