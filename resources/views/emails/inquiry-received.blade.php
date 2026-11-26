@php $settings = \App\Models\SiteSetting::current(); @endphp
@extends('emails.layout')

@section('title', 'Ново запитване')

@section('body')
    <h1 style="margin:0 0 16px;font-family:Georgia,'Times New Roman',serif;font-weight:normal;font-size:26px;">Ново запитване от сайта</h1>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;">
        @foreach ([
            'Име' => $inquiry->name,
            'Телефон' => $inquiry->phone,
            'Имейл' => $inquiry->email,
            'Вид на събитието' => $inquiry->event_type,
            'Дата на събитието' => $inquiry->event_date?->format('d.m.Y'),
            'Град / място' => $inquiry->place,
            'Продукт' => $inquiry->product_name,
        ] as $label => $value)
            @if ($value)
                <tr>
                    <td style="padding:8px 12px 8px 0;color:#4a4643;vertical-align:top;width:40%;border-bottom:1px solid #ede5da;">{{ $label }}</td>
                    <td style="padding:8px 0;vertical-align:top;border-bottom:1px solid #ede5da;">{{ $value }}</td>
                </tr>
            @endif
        @endforeach
    </table>
    <h2 style="margin:24px 0 8px;font-size:16px;">Съобщение</h2>
    <p style="margin:0;white-space:pre-line;">{{ $inquiry->message }}</p>
    <p style="margin:24px 0 0;">
        <a href="{{ url('/admin/inquiries/'.$inquiry->id.'/edit') }}" style="display:inline-block;padding:12px 20px;background:#212121;color:#f7f3ee;text-decoration:none;border-radius:4px;">Отвори в администрацията</a>
    </p>
@endsection
