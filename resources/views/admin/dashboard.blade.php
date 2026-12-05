<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invitation studio · {{ $event->celebrant_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-page">
    <header class="admin-header">
        <a class="admin-mark" href="{{ route('admin.dashboard') }}">I/A</a>
        <div><strong>Invitation studio</strong><span>{{ $event->celebrant_name }} · {{ $event->event_at->format('M j, Y') }}</span></div>
        <nav>
            <a href="{{ route('invitation') }}" target="_blank">View invitation</a>
            <form action="{{ route('admin.logout') }}" method="post">@csrf<button type="submit">Sign out</button></form>
        </nav>
    </header>

    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Administration sections">
            <a href="#overview">Overview</a>
            <a href="#invitation-settings">Invitation</a>
            <a href="#program-manager">Program</a>
            <a href="#question-manager">Questions</a>
            <a href="#guest-manager">Guest list</a>
            <a href="#rsvp-manager">RSVPs</a>
            <a href="#reminder-manager">Reminders</a>
            <a href="#email-history">Email history</a>
        </aside>

        <main class="admin-content">
            @if(session('status'))<div class="admin-flash" role="status">{{ session('status') }}</div>@endif
            @if($errors->any())
                <div class="form-notice error" role="alert"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <section class="admin-section" id="overview">
                <div class="admin-section-heading"><div><p class="eyebrow">Live overview</p><h1>Good evening, {{ auth()->user()->name }}.</h1></div><span class="status-pill {{ $event->is_published ? 'live' : '' }}">{{ $event->is_published ? 'Invitation live' : 'Invitation hidden' }}</span></div>
                <div class="stat-grid">
                    <article><span>On guest list</span><strong>{{ $stats['invited'] }}</strong></article>
                    <article><span>Seats attending</span><strong>{{ $stats['attending'] }}</strong></article>
                    <article><span>Maybe</span><strong>{{ $stats['maybe'] }}</strong></article>
                    <article><span>Declined</span><strong>{{ $stats['declined'] }}</strong></article>
                </div>
            </section>

            <section class="admin-section" id="invitation-settings">
                <div class="admin-section-heading"><div><p class="eyebrow">Invitation</p><h2>Event and visual settings</h2></div><span>Fields marked * are required</span></div>
                <form class="admin-form" action="{{ route('admin.events.update', $event) }}" method="post" enctype="multipart/form-data">
                    @csrf @method('put')
                    <div class="admin-grid two">
                        <label>Invitation title *<input name="title" value="{{ old('title', $event->title) }}" required></label>
                        <label>Celebrant name *<input name="celebrant_name" value="{{ old('celebrant_name', $event->celebrant_name) }}" required></label>
                        <label>Age<input type="number" name="age" value="{{ old('age', $event->age) }}" min="1" max="150"></label>
                        <label>Small headline *<input name="eyebrow" value="{{ old('eyebrow', $event->eyebrow) }}" required></label>
                        <label>Hero headline *<input name="headline" value="{{ old('headline', $event->headline) }}" required></label>
                        <label>Timezone *<input name="timezone" value="{{ old('timezone', $event->timezone) }}" required></label>
                    </div>
                    <label>Invitation introduction<textarea name="description" rows="3">{{ old('description', $event->description) }}</textarea></label>
                    <div class="admin-grid two">
                        <label>Event date and time *<input type="datetime-local" name="event_at" value="{{ old('event_at', $event->event_at->format('Y-m-d\TH:i')) }}" required></label>
                        <label>RSVP deadline<input type="datetime-local" name="rsvp_deadline" value="{{ old('rsvp_deadline', $event->rsvp_deadline?->format('Y-m-d\TH:i')) }}"></label>
                        <label>Venue *<input name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" required></label>
                        <label>Map URL<input type="url" name="maps_url" value="{{ old('maps_url', $event->maps_url) }}"></label>
                    </div>
                    <label>Venue address *<textarea name="venue_address" rows="2" required>{{ old('venue_address', $event->venue_address) }}</textarea></label>
                    <div class="admin-grid two">
                        <label>Dress code title *<input name="dress_code_title" value="{{ old('dress_code_title', $event->dress_code_title) }}" required></label>
                        <label>Photo description<input name="hero_image_alt" value="{{ old('hero_image_alt', $event->hero_image_alt) }}"></label>
                    </div>
                    <label>Dress code guidance<textarea name="dress_code_body" rows="3">{{ old('dress_code_body', $event->dress_code_body) }}</textarea></label>

                    <div class="image-editor">
                        <div class="admin-portrait-preview" data-admin-portrait-preview>
                            <img src="{{ $event->hero_image ? asset('storage/'.$event->hero_image) : asset('images/portrait-placeholder.svg') }}" alt="Preview" style="object-position:{{ $event->portrait_x }}% {{ $event->portrait_y }}%;transform:scale({{ $event->portrait_scale }})">
                        </div>
                        <div>
                            <label>Celebrant portrait<input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp,image/avif" data-image-input></label>
                            <label>Horizontal position <output data-output-x>{{ $event->portrait_x }}%</output><input type="range" name="portrait_x" min="0" max="100" value="{{ old('portrait_x', $event->portrait_x) }}" data-portrait-x></label>
                            <label>Vertical position <output data-output-y>{{ $event->portrait_y }}%</output><input type="range" name="portrait_y" min="0" max="100" value="{{ old('portrait_y', $event->portrait_y) }}" data-portrait-y></label>
                            <label>Zoom <output data-output-scale>{{ $event->portrait_scale }}×</output><input type="range" name="portrait_scale" min="1" max="1.5" step="0.01" value="{{ old('portrait_scale', $event->portrait_scale) }}" data-portrait-scale></label>
                        </div>
                    </div>

                    <div class="admin-grid two">
                        <div class="color-control" data-color-control>
                            <label>Gold accent<input type="color" name="accent_color" value="{{ old('accent_color', $event->accent_color) }}" data-theme-color></label>
                            <small data-color-contrast-status aria-live="polite"></small>
                        </div>
                        <div class="color-control" data-color-control>
                            <label>Electric accent<input type="color" name="secondary_color" value="{{ old('secondary_color', $event->secondary_color) }}" data-theme-color></label>
                            <small data-color-contrast-status aria-live="polite"></small>
                        </div>
                        <label>Email subject *<input name="invitation_subject" value="{{ old('invitation_subject', $event->invitation_subject) }}" required></label>
                        <label class="check-control"><input type="checkbox" name="is_published" value="1" @checked($event->is_published)><span>Public invitation is live</span></label>
                    </div>
                    <label>Invitation email message<textarea name="invitation_message" rows="4">{{ old('invitation_message', $event->invitation_message) }}</textarea></label>
                    <button class="admin-button primary" type="submit">Save invitation</button>
                </form>
            </section>

            <section class="admin-section" id="program-manager">
                <div class="admin-section-heading"><div><p class="eyebrow">Program</p><h2>Shape the flow of the night</h2></div></div>
                <div class="manager-list">
                    @foreach($event->programItems as $item)
                        <article class="manager-card">
                            <form id="program-update-{{ $item->id }}" class="admin-grid program-row" action="{{ route('admin.program.update', $item) }}" method="post">
                                @csrf @method('put')
                                <label>Time<input name="time_label" value="{{ $item->time_label }}" required></label>
                                <label>Title<input name="title" value="{{ $item->title }}" required></label>
                                <label>Description<input name="description" value="{{ $item->description }}"></label>
                                <label>Order<input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0"></label>
                                <button class="admin-button" type="submit">Update</button>
                            </form>
                            <form action="{{ route('admin.program.destroy', $item) }}" method="post">@csrf @method('delete')<button class="admin-button danger" type="submit" data-confirm="Remove this program item?">Remove</button></form>
                        </article>
                    @endforeach
                </div>
                <details class="create-panel"><summary>Add a program item</summary>
                    <form class="admin-form" action="{{ route('admin.program.store', $event) }}" method="post">@csrf
                        <div class="admin-grid four"><label>Time<input name="time_label" required placeholder="6:30 PM"></label><label>Title<input name="title" required></label><label>Description<input name="description"></label><label>Order<input type="number" name="sort_order" value="50" min="0" required></label></div>
                        <button class="admin-button primary" type="submit">Add to program</button>
                    </form>
                </details>
            </section>

            <section class="admin-section" id="question-manager">
                <div class="admin-section-heading"><div><p class="eyebrow">RSVP form</p><h2>Custom questions</h2></div></div>
                <div class="manager-list">
                    @foreach($event->questions as $question)
                        <article class="manager-card">
                            <form class="admin-form compact" action="{{ route('admin.questions.update', $question) }}" method="post">@csrf @method('put')
                                <div class="admin-grid two"><label>Question<input name="prompt" value="{{ $question->prompt }}" required></label><label>Type<select name="type">@foreach(['text','textarea','select','radio','checkbox'] as $type)<option @selected($question->type === $type)>{{ $type }}</option>@endforeach</select></label></div>
                                <label>Options, one per line<textarea name="options_text" rows="3">{{ implode("\n", $question->options ?? []) }}</textarea></label>
                                <div class="inline-controls"><label>Order <input type="number" name="sort_order" value="{{ $question->sort_order }}" min="0"></label><label class="check-control"><input type="checkbox" name="is_required" value="1" @checked($question->is_required)><span>Required</span></label><label class="check-control"><input type="checkbox" name="is_active" value="1" @checked($question->is_active)><span>Active</span></label><button class="admin-button" type="submit">Update</button></div>
                            </form>
                            <form action="{{ route('admin.questions.destroy', $question) }}" method="post">@csrf @method('delete')<button class="admin-button danger" type="submit" data-confirm="Remove this question and its saved answers?">Remove</button></form>
                        </article>
                    @endforeach
                </div>
                <details class="create-panel"><summary>Add a question</summary>
                    <form class="admin-form" action="{{ route('admin.questions.store', $event) }}" method="post">@csrf
                        <div class="admin-grid two"><label>Question<input name="prompt" required></label><label>Type<select name="type"><option>text</option><option>textarea</option><option>select</option><option>radio</option><option>checkbox</option></select></label></div>
                        <label>Options, one per line<textarea name="options_text" rows="3"></textarea></label>
                        <div class="inline-controls"><label>Order <input type="number" name="sort_order" value="40" min="0"></label><label class="check-control"><input type="checkbox" name="is_required" value="1"><span>Required</span></label><label class="check-control"><input type="checkbox" name="is_active" value="1" checked><span>Active</span></label></div>
                        <button class="admin-button primary" type="submit">Add question</button>
                    </form>
                </details>
            </section>

            <section class="admin-section" id="guest-manager">
                <div class="admin-section-heading"><div><p class="eyebrow">Guest list</p><h2>Invitations and recipients</h2></div><form action="{{ route('admin.guests.send-pending', $event) }}" method="post">@csrf<button class="admin-button primary" type="submit">Send pending invitations</button></form></div>
                <div class="table-wrap"><table class="admin-table"><thead><tr><th>Guest</th><th>Email</th><th>RSVP</th><th>Invitation</th><th>Actions</th></tr></thead><tbody>
                    @forelse($event->guests as $guest)
                        <tr>
                            <td><strong>{{ $guest->full_name }}</strong><small>{{ $guest->notes }}</small></td><td>{{ $guest->email }}</td><td><span class="status-pill">{{ $guest->rsvp?->attendance ?? 'pending' }}</span></td><td>{{ $guest->invitation_sent_at?->diffForHumans() ?? 'Not sent' }}</td>
                            <td class="table-actions">
                                <form action="{{ route('admin.guests.send', $guest) }}" method="post">@csrf<button class="admin-button" type="submit">{{ $guest->invitation_sent_at ? 'Resend' : 'Send' }}</button></form>
                                <details><summary class="admin-button">Edit</summary><form class="table-edit-form" action="{{ route('admin.guests.update', $guest) }}" method="post">@csrf @method('put')<label>Name<input name="full_name" value="{{ $guest->full_name }}" required></label><label>Email<input type="email" name="email" value="{{ $guest->email }}" required></label><label>Notes<input name="notes" value="{{ $guest->notes }}"></label><button class="admin-button primary" type="submit">Save guest</button></form></details>
                                <form action="{{ route('admin.guests.destroy', $guest) }}" method="post">@csrf @method('delete')<button class="admin-button danger" data-confirm="Remove this guest?" type="submit">Remove</button></form>
                            </td>
                        </tr>
                    @empty<tr><td colspan="5">No guests yet. Add the first recipient below.</td></tr>@endforelse
                </tbody></table></div>
                <details class="create-panel"><summary>Add a guest</summary>
                    <form class="admin-form" action="{{ route('admin.guests.store', $event) }}" method="post">@csrf<div class="admin-grid three"><label>Full name<input name="full_name" required></label><label>Email<input type="email" name="email" required></label><label>Notes<input name="notes"></label></div><button class="admin-button primary" type="submit">Add guest</button></form>
                </details>
            </section>

            <section class="admin-section" id="rsvp-manager">
                <div class="admin-section-heading"><div><p class="eyebrow">Responses</p><h2>RSVP manager</h2></div><a class="admin-button" href="{{ route('admin.rsvps.export', $event) }}">Export CSV</a></div>
                <div class="response-grid">
                    @forelse($event->rsvps as $rsvp)
                        <article class="response-card">
                            <div><span class="status-pill {{ $rsvp->attendance === 'attending' ? 'live' : '' }}">{{ $rsvp->attendance }}</span><time>{{ $rsvp->created_at->format('M j, g:i A') }}</time></div>
                            <h3>{{ $rsvp->full_name }}</h3><p>{{ $rsvp->email }} · Party of {{ $rsvp->guest_count }}</p>
                            @if($rsvp->message)<blockquote>{{ $rsvp->message }}</blockquote>@endif
                            @if($rsvp->answers->isNotEmpty())<dl>@foreach($rsvp->answers as $answer)<div><dt>{{ $answer->question?->prompt }}</dt><dd>{{ implode(', ', $answer->answer ?? []) }}</dd></div>@endforeach</dl>@endif
                            <form class="inline-controls" action="{{ route('admin.rsvps.update', $rsvp) }}" method="post">@csrf @method('put')<select name="attendance"><option value="attending" @selected($rsvp->attendance === 'attending')>attending</option><option value="maybe" @selected($rsvp->attendance === 'maybe')>maybe</option><option value="declined" @selected($rsvp->attendance === 'declined')>declined</option></select><input type="number" name="guest_count" min="1" max="10" value="{{ $rsvp->guest_count }}"><input type="hidden" name="message" value="{{ $rsvp->message }}"><button class="admin-button" type="submit">Update</button></form>
                            <form action="{{ route('admin.rsvps.destroy', $rsvp) }}" method="post">@csrf @method('delete')<button class="admin-button danger" type="submit" data-confirm="Remove this RSVP response?">Remove response</button></form>
                        </article>
                    @empty<p>No RSVP responses yet.</p>@endforelse
                </div>
            </section>

            <section class="admin-section" id="reminder-manager">
                <div class="admin-section-heading"><div><p class="eyebrow">Automation</p><h2>Email reminder schedule</h2></div><span>Use {name} and {days} in messages</span></div>
                <div class="manager-list">
                    @foreach($event->reminderRules as $rule)
                        <article class="manager-card reminder-card">
                            <form class="admin-form compact" action="{{ route('admin.reminders.update', $rule) }}" method="post">@csrf @method('put')
                                <div class="admin-grid four"><label>Name<input name="name" value="{{ $rule->name }}" required></label><label>Kind<select name="kind"><option value="weekly" @selected($rule->kind === 'weekly')>Weekly</option><option value="days_before" @selected($rule->kind === 'days_before')>Days before</option></select></label><label>Days before<input type="number" name="days_before" value="{{ $rule->days_before }}" min="0"></label><label>Weekday<select name="weekday">@foreach(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $number => $day)<option value="{{ $number }}" @selected($rule->weekday === $number)>{{ $day }}</option>@endforeach</select></label></div>
                                <div class="admin-grid two"><label>Send time<input type="time" name="send_at" value="{{ substr($rule->send_at, 0, 5) }}" required></label><label>Subject<input name="subject" value="{{ $rule->subject }}" required></label></div><label>Message<textarea name="body" rows="3" required>{{ $rule->body }}</textarea></label>
                                <div class="inline-controls"><label class="check-control"><input type="checkbox" name="is_active" value="1" @checked($rule->is_active)><span>Active</span></label><button class="admin-button" type="submit">Update rule</button></div>
                            </form>
                            <form action="{{ route('admin.reminders.destroy', $rule) }}" method="post">@csrf @method('delete')<button class="admin-button danger" type="submit" data-confirm="Remove this reminder rule?">Remove</button></form>
                        </article>
                    @endforeach
                </div>
                <details class="create-panel"><summary>Add a reminder rule</summary><form class="admin-form" action="{{ route('admin.reminders.store', $event) }}" method="post">@csrf
                    <div class="admin-grid four"><label>Name<input name="name" required></label><label>Kind<select name="kind"><option value="days_before">Days before</option><option value="weekly">Weekly</option></select></label><label>Days before<input type="number" name="days_before" value="5" min="0"></label><label>Weekday<select name="weekday">@foreach(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $number => $day)<option value="{{ $number }}">{{ $day }}</option>@endforeach</select></label></div>
                    <div class="admin-grid two"><label>Send time<input type="time" name="send_at" value="09:00" required></label><label>Subject<input name="subject" required></label></div><label>Message<textarea name="body" rows="3" required></textarea></label><label class="check-control"><input type="checkbox" name="is_active" value="1" checked><span>Active</span></label><button class="admin-button primary" type="submit">Add reminder</button>
                </form></details>
            </section>

            <section class="admin-section" id="email-history">
                <div class="admin-section-heading"><div><p class="eyebrow">Delivery log</p><h2>Recent email activity</h2></div><span>Latest 20 entries</span></div>
                <div class="table-wrap"><table class="admin-table"><thead><tr><th>Recipient</th><th>Type</th><th>Subject</th><th>Status</th><th>Time</th></tr></thead><tbody>@forelse($emailLogs as $log)<tr><td>{{ $log->recipient }}</td><td>{{ $log->type }}</td><td>{{ $log->subject }}</td><td><span class="status-pill {{ $log->status === 'sent' ? 'live' : '' }}">{{ $log->status }}</span></td><td>{{ ($log->sent_at ?? $log->created_at)?->diffForHumans() }}</td></tr>@empty<tr><td colspan="5">No email activity yet.</td></tr>@endforelse</tbody></table></div>
            </section>
        </main>
    </div>
</body>
</html>
