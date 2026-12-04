<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email preferences updated</title>
    @vite(['resources/css/app.css'])
</head>
<body class="minimal-page">
    <main class="minimal-card">
        <p class="eyebrow">Email preferences</p>
        <h1>You're unsubscribed.</h1>
        <p>{{ $guest->full_name }}, we will not send more invitation emails to {{ $guest->email }}. Your RSVP remains saved.</p>
        <a class="button button-dark" href="{{ route('invitation', ['invite' => $guest->token]) }}">Return to the invitation</a>
    </main>
</body>
</html>
