@php($renderedBody = str_replace(['{name}', '{days}'], [$guest->full_name, $daysRemaining], $rule->body))
<!doctype html>
<html><body style="margin:0;background:#08080a;color:#f8f5ef;font-family:Arial,sans-serif">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#08080a;padding:36px 16px"><tr><td align="center">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;border:1px solid #343438;background:#111114">
    <tr><td style="padding:40px;color:#f6c453;font-size:12px;letter-spacing:3px;text-transform:uppercase">{{ $guest->event->title }}</td></tr>
    <tr><td style="padding:0 40px;font-family:Georgia,serif;font-size:44px;line-height:1.05">{{ $daysRemaining }} days<br>until the night.</td></tr>
    <tr><td style="padding:28px 40px;color:#c8c5c0;font-size:17px;line-height:1.7">{{ $renderedBody }}</td></tr>
    <tr><td style="padding:0 40px 40px"><a href="{{ route('invitation', ['invite' => $guest->token]) }}" style="display:inline-block;background:#f6c453;color:#09090b;padding:16px 24px;text-decoration:none;font-weight:bold">Review details or RSVP</a></td></tr>
    <tr><td style="padding:24px 40px;border-top:1px solid #343438;color:#888;font-size:12px"><a href="{{ URL::signedRoute('unsubscribe', ['guest' => $guest->token]) }}" style="color:#bbb">Unsubscribe from reminders</a></td></tr>
</table></td></tr></table>
</body></html>
