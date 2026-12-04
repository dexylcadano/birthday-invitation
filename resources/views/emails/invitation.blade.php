<!doctype html>
<html><body style="margin:0;background:#08080a;color:#f8f5ef;font-family:Arial,sans-serif">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#08080a;padding:36px 16px"><tr><td align="center">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;border:1px solid #343438;background:#111114">
    <tr><td style="padding:44px 40px 20px;color:#f6c453;font-size:12px;letter-spacing:3px;text-transform:uppercase">A private invitation</td></tr>
    <tr><td style="padding:0 40px;font-family:Georgia,serif;font-size:52px;line-height:1">{{ $guest->event->celebrant_name }}</td></tr>
    <tr><td style="padding:20px 40px 8px;font-size:24px">Hello {{ $guest->full_name }},</td></tr>
    <tr><td style="padding:0 40px 24px;color:#c8c5c0;font-size:17px;line-height:1.7">{{ $guest->event->invitation_message }}</td></tr>
    <tr><td style="padding:0 40px 16px"><strong>{{ $guest->event->event_at->timezone($guest->event->timezone)->format('F j, Y · g:i A') }}</strong><br>{{ $guest->event->venue_name }}<br><span style="color:#aaa">{{ $guest->event->venue_address }}</span></td></tr>
    <tr><td style="padding:24px 40px 44px"><a href="{{ route('invitation', ['invite' => $guest->token]) }}" style="display:inline-block;background:#f6c453;color:#09090b;padding:16px 24px;text-decoration:none;font-weight:bold">Open your invitation</a></td></tr>
    <tr><td style="padding:24px 40px;border-top:1px solid #343438;color:#888;font-size:12px">You received this because the host added you to the guest list. <a href="{{ URL::signedRoute('unsubscribe', ['guest' => $guest->token]) }}" style="color:#bbb">Unsubscribe</a></td></tr>
</table></td></tr></table>
</body></html>
