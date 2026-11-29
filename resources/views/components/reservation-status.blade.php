@props(['status'])

@php
    [$label, $tone] = match ($status) {
        'approved' => ['Diterima', 'approval-approved'],
        'rejected' => ['Ditolak', 'approval-rejected'],
        default => ['Menunggu', 'approval-pending'],
    };
@endphp

<span class="approval-badge mt-0 shrink-0 {{ $tone }}">{{ $label }}</span>
