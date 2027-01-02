@props(['event'])

@php
    $placeholder = match ($event->sport->name) {
        'Футбол' => 'football',
        'Баскетбол' => 'basketball',
        'Бягане' => 'running',
        default => 'default',
    };
@endphp

<img
    src="{{ $event->image_path ? asset('storage/' . $event->image_path) : asset('images/sports/' . $placeholder . '.svg') }}"
    alt="{{ $event->title }}"
    class="event-image"
>