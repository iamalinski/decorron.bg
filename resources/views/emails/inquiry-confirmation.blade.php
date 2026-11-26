@php $settings = \App\Models\SiteSetting::current(); @endphp
@extends('emails.layout')

@section('title', 'Получихме вашето запитване')

@section('body')
    <h1 style="margin:0 0 16px;font-family:Georgia,'Times New Roman',serif;font-weight:normal;font-size:26px;">Здравейте, {{ $inquiry->name }}!</h1>
    <p style="margin:0 0 16px;">Благодарим ви за запитването. Получихме го и ще се свържем с вас до един работен ден с идеи и ориентировъчна оферта.</p>
    @if ($inquiry->product_name || $inquiry->event_date)
        <p style="margin:0 0 16px;color:#4a4643;">
            @if ($inquiry->product_name)Продукт: {{ $inquiry->product_name }}<br>@endif
            @if ($inquiry->event_date)Дата на събитието: {{ $inquiry->event_date->format('d.m.Y') }}@endif
        </p>
    @endif
    <p style="margin:0 0 16px;">Ако искате да добавите нещо, просто отговорете на този имейл или ни се обадете{{ $settings->phone ? ' на '.$settings->phone : '' }}.</p>
    <p style="margin:24px 0 0;">Поздрави,<br>Вероника Алинска и екипът на Decorron</p>
@endsection
