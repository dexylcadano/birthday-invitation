<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invitation administration</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-page">
    <header class="admin-header">
        <a class="admin-mark" href="{{ route('admin.dashboard') }}">I/A</a>
        <div>
            <strong>Invitation administration</strong>
            <span>Birthday invitation administration</span>
        </div>
        <nav>
            <a href="{{ route('invitation') }}" target="_blank" rel="noopener">View invitation</a>
            <form action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button type="submit">Sign out</button>
            </form>
        </nav>
    </header>

    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Administration sections">
            <a href="#invitation-settings">Invitation</a>
            <a href="#guest-manager">Guest list</a>
        </aside>

        <main class="admin-content">
        @if(session('status'))
            <div class="admin-flash" role="status">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="form-notice error" role="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="admin-section" id="invitation-settings">
            <div class="admin-section-heading">
                <div>
                    <p class="eyebrow">Invitation</p>
                    <h1>Event settings</h1>
                    <p>Only details displayed on the public invitation are included here.</p>
                </div>
            </div>

            <form class="admin-form" action="{{ route('admin.events.update', $event) }}" method="post">
                @csrf
                @method('put')
                <div class="admin-grid two">
                    <label>Invitation title *<input name="title" value="{{ old('title', $event->title) }}" required maxlength="150"></label>
                    <label>Celebrant name *<input name="celebrant_name" value="{{ old('celebrant_name', $event->celebrant_name) }}" required maxlength="150"></label>
                    <label>Age<input type="number" name="age" value="{{ old('age', $event->age) }}" min="1" max="150"></label>
                    <label>Headline *<input name="headline" value="{{ old('headline', $event->headline) }}" required maxlength="190"></label>
                    <label>Event date and time *<input type="datetime-local" name="event_at" value="{{ old('event_at', $event->event_at->format('Y-m-d\TH:i')) }}" required></label>
                    <label>Timezone *<input name="timezone" value="{{ old('timezone', $event->timezone) }}" required maxlength="100"></label>
                    <label>Venue name *<input name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" required maxlength="190"></label>
                    <label>Map URL<input type="url" name="maps_url" value="{{ old('maps_url', $event->maps_url) }}" maxlength="2000"></label>
                </div>
                <label>Invitation description<textarea name="description" rows="4" maxlength="2000">{{ old('description', $event->description) }}</textarea></label>
                <label>Venue address *<textarea name="venue_address" rows="3" required maxlength="1000">{{ old('venue_address', $event->venue_address) }}</textarea></label>
                <input type="hidden" name="is_published" value="0">
                <label class="check-control"><input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published', $event->is_published))><span>Public invitation is live</span></label>
                <button class="admin-button primary" type="submit">Save invitation settings</button>
            </form>
        </section>

        <section class="admin-section" id="guest-manager">
            <div class="admin-section-heading">
                <div>
                    <p class="eyebrow">Administration</p>
                    <h1>Guest List</h1>
                    <p>Manage attendee contact details and attendance status.</p>
                </div>
                <a class="admin-button" href="{{ route('admin.guests.export') }}">Download for Excel</a>
            </div>

            <div class="table-wrap">
                <table class="admin-table guest-table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Cellphone</th>
                            <th>Email</th>
                            <th>Attendance</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $guest)
                            <tr>
                                <td><input form="guest-update-{{ $guest->id }}" name="full_name" value="{{ $guest->full_name }}" required maxlength="255" aria-label="Full name"></td>
                                <td><input form="guest-update-{{ $guest->id }}" name="cellphone_number" value="{{ $guest->cellphone_number }}" maxlength="30" inputmode="tel" aria-label="Cellphone number"></td>
                                <td><input form="guest-update-{{ $guest->id }}" type="email" name="email" value="{{ $guest->email }}" maxlength="255" aria-label="Email"></td>
                                <td>
                                    <select form="guest-update-{{ $guest->id }}" name="attendance" required aria-label="Attendance">
                                        @foreach(['pending' => 'Pending', 'attending' => 'Attending', 'declined' => 'Declined'] as $value => $label)
                                            <option value="{{ $value }}" @selected($guest->attendance === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input form="guest-update-{{ $guest->id }}" name="notes" value="{{ $guest->notes }}" maxlength="1000" aria-label="Notes"></td>
                                <td class="table-actions">
                                    <form id="guest-update-{{ $guest->id }}" action="{{ route('admin.guests.update', $guest) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <button class="admin-button" type="submit">Save</button>
                                    </form>
                                    <form action="{{ route('admin.guests.destroy', $guest) }}" method="post" data-confirm="Remove this guest from the list?">
                                        @csrf
                                        @method('delete')
                                        <button class="admin-button danger" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No guests have been added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form class="admin-form compact-form" action="{{ route('admin.guests.store') }}" method="post">
                @csrf
                <h2>Add a guest</h2>
                <div class="admin-grid two">
                    <label>Full name *<input name="full_name" value="{{ old('full_name') }}" required maxlength="255"></label>
                    <label>Cellphone number<input name="cellphone_number" value="{{ old('cellphone_number') }}" maxlength="30" inputmode="tel"></label>
                    <label>Email<input type="email" name="email" value="{{ old('email') }}" maxlength="255"></label>
                    <label>Attendance *
                        <select name="attendance" required>
                            @foreach(['pending' => 'Pending', 'attending' => 'Attending', 'declined' => 'Declined'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('attendance', 'pending') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <label>Notes<textarea name="notes" rows="3" maxlength="1000">{{ old('notes') }}</textarea></label>
                <button class="admin-button primary" type="submit">Add guest</button>
            </form>
        </section>
        </main>
    </div>
</body>
</html>
