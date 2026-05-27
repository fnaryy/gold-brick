@extends('emails.layout')

@section('title', 'Заявка получена')

@section('content')
    @php
        /** @var \App\Models\Booking $booking */
        $booking->loadMissing(['event', 'timeSlot', 'city']);
    @endphp

    <h2>Здравствуйте, {{ $booking->full_name }}!</h2>
    <p>Мы получили вашу заявку на участие в&nbsp;мероприятии <strong>«{{ $booking->event->title }}»</strong>. Администратор свяжется с&nbsp;вами для подтверждения деталей.</p>

    <div class="details">
        <p><strong>Мероприятие:</strong> {{ $booking->event->title }}</p>
        <p><strong>Дата:</strong> {{ $booking->date->format('d.m.Y') }}</p>
        <p><strong>Время:</strong> {{ $booking->timeSlot->display_name }}</p>
        <p><strong>Город:</strong> {{ $booking->city->name }}</p>
        @if ($booking->school)
            <p><strong>Учебное заведение:</strong> {{ $booking->school }}</p>
        @endif
        <p><strong>Телефон:</strong> {{ $booking->phone }}</p>
        <p><strong>Стоимость:</strong> {{ $booking->event->price_formatted }}</p>
    </div>

    <p>Если у&nbsp;вас появятся вопросы — просто ответьте на&nbsp;это письмо или напишите нам.</p>
    <p>До&nbsp;встречи на&nbsp;мероприятии!<br>Команда COLD&nbsp;Bricks</p>
@endsection
