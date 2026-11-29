@props(['startsAt', 'endsAt'])

@php
    $localStart = $startsAt->timezone(\App\Models\Reservation::TIMEZONE);
    $localEnd = $endsAt->timezone(\App\Models\Reservation::TIMEZONE);
@endphp

<p class="text-sm text-cafe-muted">
    <time datetime="{{ $localStart->toIso8601String() }}">{{ $localStart->format('d/m/Y, H:i') }}</time>
    –
    <time datetime="{{ $localEnd->toIso8601String() }}">{{ $localEnd->format($localStart->isSameDay($localEnd) ? 'H:i' : 'd/m/Y, H:i') }}</time>
    WIB
</p>
