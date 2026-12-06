@php
    $event = $guest->event;
    $eventDate = $event->event_at->copy()->timezone($event->timezone);
    $rsvpDeadline = $event->rsvp_deadline?->copy()->timezone($event->timezone);
    $accent = preg_match('/^#[0-9a-fA-F]{6}$/', (string) $event->accent_color) ? $event->accent_color : '#D9B66D';
    $ageSuffix = $event->age
        ? (($event->age % 100 >= 11 && $event->age % 100 <= 13) ? 'th' : ([1 => 'st', 2 => 'nd', 3 => 'rd'][$event->age % 10] ?? 'th'))
        : null;
    $milestone = $event->age ? $event->age.$ageSuffix : null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>{{ $event->invitation_subject }}</title>
    <style>
        @media only screen and (max-width: 640px) {
            .email-shell { width: 100% !important; }
            .email-padding { padding-left: 24px !important; padding-right: 24px !important; }
            .celebrant-name { font-size: 42px !important; }
            .milestone-number { font-size: 68px !important; }
            .event-value { font-size: 20px !important; }
            .button-cell { display: block !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#29050e;color:#fff8eb;font-family:Montserrat,Arial,sans-serif;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
    A private invitation to celebrate {{ $event->celebrant_name }} on {{ $eventDate->format('F j, Y') }}.
</div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#29050e" style="width:100%;background:#29050e;">
<tr><td align="center" style="padding:32px 12px;">
<table role="presentation" class="email-shell" width="620" cellspacing="0" cellpadding="0" border="0" bgcolor="#3c0814" style="width:620px;max-width:620px;background:#3c0814;border:1px solid {{ $accent }};box-shadow:0 20px 45px rgba(11,1,8,.45);">
    <tr><td class="email-padding" align="center" style="padding:36px 44px 18px;color:#e7cc99;font-size:11px;font-weight:700;line-height:1.6;letter-spacing:3px;text-transform:uppercase;">A little mystery. A lot of glamour.</td></tr>
    <tr><td align="center" style="padding:0 44px;color:{{ $accent }};font-family:Georgia,'Times New Roman',serif;font-size:20px;line-height:1;letter-spacing:8px;">&#10022;&nbsp;&nbsp;&mdash;&nbsp;&nbsp;&#10022;</td></tr>
    <tr><td class="email-padding" align="center" style="padding:22px 44px 4px;color:#f5e5c8;font-size:11px;font-weight:700;line-height:1.5;letter-spacing:3px;text-transform:uppercase;">A private invitation</td></tr>
    <tr><td class="email-padding" align="center" style="padding:8px 44px;color:#f5e5c8;font-size:11px;font-weight:700;line-height:1.5;letter-spacing:3px;text-transform:uppercase;">You are invited to</td></tr>
    <tr><td class="celebrant-name email-padding" align="center" style="padding:0 44px;color:#fff5e4;font-family:Georgia,'Times New Roman',serif;font-size:54px;font-style:italic;line-height:1.15;">{{ $event->celebrant_name }}'s</td></tr>
    <tr><td align="center" style="padding:18px 24px 30px;">
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:auto;"><tr>
            @if($milestone)
                <td class="milestone-number" valign="middle" style="padding:0 12px;color:{{ $accent }};font-family:Georgia,'Times New Roman',serif;font-size:86px;font-style:italic;line-height:1;">{{ $milestone }}</td>
            @endif
            <td valign="middle" style="padding:0 12px;color:#fff8eb;font-family:Georgia,'Times New Roman',serif;font-size:27px;line-height:1.15;text-align:left;">Birthday<br> <em>Celebration</em></td>
        </tr></table>
    </td></tr>
    <tr><td class="email-padding" style="padding:0 44px;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#f6f0e6" style="width:100%;background:#f6f0e6;border:1px solid #e2c990;color:#4a0c19;">
            <tr><td align="center" style="padding:26px 28px 8px;color:#720d19;font-size:11px;font-weight:700;line-height:1.5;letter-spacing:2px;text-transform:uppercase;">Save the date</td></tr>
            <tr><td style="padding:0 28px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;border-top:1px solid #cbb17f;border-bottom:1px solid #cbb17f;"><tr>
                    <td align="center" style="padding:18px 8px;color:#720d19;font-size:11px;font-weight:700;line-height:1.4;letter-spacing:2px;text-transform:uppercase;">{{ strtoupper($eventDate->format('F')) }}</td>
                    <td align="center" style="width:80px;padding:12px 8px;border-right:1px solid #cbb17f;border-left:1px solid #cbb17f;color:#720d19;font-family:Georgia,'Times New Roman',serif;font-size:42px;line-height:1;">{{ $eventDate->format('d') }}</td>
                    <td align="center" style="padding:18px 8px;color:#720d19;font-size:11px;font-weight:700;line-height:1.4;letter-spacing:2px;">{{ $eventDate->format('Y') }}</td>
                </tr></table>
            </td></tr>
            <tr><td class="event-value" align="center" style="padding:22px 28px 4px;color:#720d19;font-family:Georgia,'Times New Roman',serif;font-size:23px;line-height:1.4;">{{ $eventDate->format('g:i A') }} &middot; {{ $event->venue_name }}</td></tr>
            <tr><td align="center" style="padding:0 28px 8px;color:#785d61;font-size:14px;line-height:1.6;">{{ $event->venue_address }}</td></tr>
            @if($rsvpDeadline)
                <tr><td align="center" style="padding:10px 28px 26px;color:#720d19;font-size:12px;font-weight:700;line-height:1.5;letter-spacing:1px;text-transform:uppercase;">Kindly reply by {{ $rsvpDeadline->format('F j, Y') }}</td></tr>
            @else
                <tr><td style="height:22px;line-height:22px;">&nbsp;</td></tr>
            @endif
        </table>
    </td></tr>
    <tr><td class="email-padding" style="padding:30px 44px 8px;color:#fff8eb;font-family:Georgia,'Times New Roman',serif;font-size:24px;line-height:1.4;">Hello {{ $guest->full_name }},</td></tr>
    <tr><td class="email-padding" style="padding:0 44px 26px;color:#f3dfc4;font-size:17px;line-height:1.8;">{{ $event->invitation_message }}</td></tr>
    <tr><td class="email-padding button-cell" align="center" style="padding:4px 44px 38px;"><a href="{{ route('invitation', ['invite' => $guest->token]) }}" style="display:inline-block;padding:16px 28px;border:1px solid #f0d28e;background:{{ $accent }};color:#32101a;font-size:13px;font-weight:700;line-height:1.3;letter-spacing:1.5px;text-decoration:none;text-transform:uppercase;">Open your invitation</a></td></tr>
    <tr><td align="center" style="padding:0 44px 32px;color:{{ $accent }};font-family:Georgia,'Times New Roman',serif;font-size:22px;font-style:italic;line-height:1.4;">See you under the disco ball.</td></tr>
    <tr><td class="email-padding" align="center" style="padding:22px 44px;border-top:1px solid #70404a;color:#bda9a7;font-size:12px;line-height:1.7;">You received this invitation because the host added you to the guest list.<br><a href="{{ URL::signedRoute('unsubscribe', ['guest' => $guest->token]) }}" style="color:#e5c98e;text-decoration:underline;">Unsubscribe from event emails</a></td></tr>
</table>
</td></tr>
</table>
</body>
</html>
