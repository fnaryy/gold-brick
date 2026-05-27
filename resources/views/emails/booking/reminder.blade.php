@extends('emails.layout')

@section('title', 'Напоминание о мероприятии')

@section('content')
    @php
        /** @var \App\Models\Booking $booking */
        /** @var int $daysBefore */
        $booking->loadMissing(['event', 'timeSlot', 'city']);

        $headline = $daysBefore === 1
            ? 'Уже завтра!'
            : 'Через 3 дня — наше мероприятие';
    @endphp

    <h2>{{ $headline }}</h2>
    <p>Здравствуйте, {{ $booking->full_name }}! Напоминаем, что
        @if ($daysBefore === 1)
            <strong>завтра, {{ $booking->date->format('d.m.Y') }},</strong>
        @else
            <strong>{{ $booking->date->format('d.m.Y') }} (через 3&nbsp;дня)</strong>
        @endif
        состоится мероприятие <strong>«{{ $booking->event->title }}»</strong>.</p>

    <div class="details">
        <p><strong>Время:</strong> {{ $booking->timeSlot->display_name }}</p>
        <p><strong>Город:</strong> {{ $booking->city->name }}</p>
        <p><strong>Стоимость:</strong> {{ $booking->event->price_formatted }}</p>
    </div>

    <p>Если планы изменились — пожалуйста, ответьте на&nbsp;это письмо или свяжитесь с&nbsp;нами по&nbsp;телефону.</p>
    <p>Ждём вас!<br>Команда GOLD&nbsp;Bricks</p>
@endsection
