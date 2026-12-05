<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08080a">
    <meta name="description" content="{{ $event->title }} — birthday invitation for {{ $event->celebrant_name }}">
    <title>{{ $event->title }} · {{ $event->celebrant_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $accentOnDark = \App\Support\AccessibleColor::onBackground($event->accent_color, '#08080a');
        $hotOnDark = \App\Support\AccessibleColor::onBackground($event->secondary_color, '#08080a', [$event->accent_color]);
        $accentContrast = \App\Support\AccessibleColor::foregroundFor($event->accent_color);
        $hotContrast = \App\Support\AccessibleColor::foregroundFor($event->secondary_color);
    @endphp
    <style>
        :root {
            --accent: {{ $event->accent_color }};
            --accent-on-dark: {{ $accentOnDark }};
            --accent-contrast: {{ $accentContrast }};
            --hot: {{ $event->secondary_color }};
            --hot-on-dark: {{ $hotOnDark }};
            --hot-contrast: {{ $hotContrast }};
        }
    </style>
</head>
<body class="invitation-page">
    <a class="skip-link" href="#main">Skip to invitation</a>

    <div class="invitation-gate" id="invitationGate" role="dialog" aria-labelledby="gateTitle" aria-describedby="gateDescription">
        <div class="gate-grain" aria-hidden="true"></div>
        <p class="gate-kicker">A private invitation</p>
        <h1 id="gateTitle">{{ $event->celebrant_name }}</h1>
        <p id="gateDescription">One night. A new era.</p>
        <button class="button button-light" type="button" id="openInvitation">Open the invitation</button>
        <p class="gate-date">{{ $event->event_at->timezone($event->timezone)->format('d · m · Y') }}</p>
    </div>

    <header class="site-header" id="top">
        <a class="wordmark" href="#top" aria-label="Back to top">I/A</a>
        <nav aria-label="Invitation sections">
            <a href="#details">Details</a>
            <a href="#dress-code">The look</a>
            <a href="#program">Program</a>
            <a class="nav-rsvp" href="#rsvp">RSVP</a>
        </nav>
    </header>

    <main id="main">
        <section class="hero" aria-labelledby="heroTitle">
            <div class="hero-copy reveal">
                <p class="eyebrow">{{ $event->eyebrow }}</p>
                <h1 id="heroTitle"><span>{{ $event->celebrant_name }}</span><em>{{ $event->headline }}</em></h1>
                <p class="hero-intro">{{ $event->description }}</p>
                <a class="text-link" href="#details">Enter the celebration</a>
            </div>

            <div class="portrait-stage reveal" data-portrait-stage>
                <div class="portrait-number" aria-hidden="true">{{ $event->age ?: 'XX' }}</div>
                <div class="portrait-frame">
                    <img
                        src="{{ $event->hero_image ? asset('storage/'.$event->hero_image) : asset('images/portrait-placeholder.svg') }}"
                        alt="{{ $event->hero_image_alt ?: 'Celebrant portrait placeholder' }}"
                        style="object-position: {{ $event->portrait_x }}% {{ $event->portrait_y }}%; transform: scale({{ $event->portrait_scale }});"
                    >
                </div>
                <p class="portrait-caption">An original celebration of style, reinvention & joy</p>
            </div>

            <div class="hero-marquee" aria-hidden="true">
                <div>ICON / AFTER DARK · {{ strtoupper($event->celebrant_name) }} · OWN THE NIGHT · </div>
            </div>
        </section>

        <section class="countdown-section" aria-label="Countdown to the party">
            <p>The night begins in</p>
            <div class="countdown" data-countdown="{{ $event->event_at->copy()->timezone($event->timezone)->toIso8601String() }}">
                <div><strong data-days>00</strong><span>Days</span></div>
                <div><strong data-hours>00</strong><span>Hours</span></div>
                <div><strong data-minutes>00</strong><span>Minutes</span></div>
                <div><strong data-seconds>00</strong><span>Seconds</span></div>
            </div>
        </section>

        <section class="details-section section-shell" id="details" aria-labelledby="detailsTitle">
            <div class="section-index reveal"><span>The invitation</span><span>{{ $event->event_at->timezone($event->timezone)->format('Y') }}</span></div>
            <div class="details-grid">
                <div class="display-date reveal">
                    <span>{{ $event->event_at->timezone($event->timezone)->format('M') }}</span>
                    <strong>{{ $event->event_at->timezone($event->timezone)->format('d') }}</strong>
                    <span>{{ $event->event_at->timezone($event->timezone)->format('l') }}</span>
                </div>
                <div class="details-copy reveal">
                    <p class="eyebrow">Save the date</p>
                    <h2 id="detailsTitle">Come as you are.<br>Leave as an icon.</h2>
                    <dl class="detail-list">
                        <div><dt>When</dt><dd>{{ $event->event_at->timezone($event->timezone)->format('F j, Y · g:i A') }}</dd></div>
                        <div><dt>Where</dt><dd>{{ $event->venue_name }}<br><span>{{ $event->venue_address }}</span></dd></div>
                        @if($event->rsvp_deadline)
                            <div><dt>Reply by</dt><dd>{{ $event->rsvp_deadline->timezone($event->timezone)->format('F j, Y') }}</dd></div>
                        @endif
                    </dl>
                    @if($event->maps_url)
                        <a class="button button-outline" href="{{ $event->maps_url }}" target="_blank" rel="noreferrer">View the venue</a>
                    @endif
                </div>
            </div>
        </section>

        <section class="dress-section" id="dress-code" aria-labelledby="dressTitle">
            <div class="dress-visual reveal" aria-hidden="true">
                <span class="dress-word dress-word-one">Bold</span>
                <span class="dress-word dress-word-two">Electric</span>
                <span class="dress-word dress-word-three">You</span>
                <div class="disco-orbit"><i></i></div>
            </div>
            <div class="dress-copy reveal">
                <p class="eyebrow">The look</p>
                <h2 id="dressTitle">{{ $event->dress_code_title }}</h2>
                <p>{{ $event->dress_code_body }}</p>
                <div class="palette" aria-label="Suggested color palette">
                    <span style="--swatch:#0a0a0c">Black</span>
                    <span style="--swatch:#f3efe7">Ivory</span>
                    <span style="--swatch:#b9bbc0">Silver</span>
                    <span style="--swatch:{{ $event->secondary_color }}">Electric pink</span>
                </div>
            </div>
        </section>

        <section class="program-section section-shell" id="program" aria-labelledby="programTitle">
            <div class="program-heading reveal">
                <p class="eyebrow">The program</p>
                <h2 id="programTitle">One night,<br>told in chapters.</h2>
            </div>
            <ol class="timeline">
                @foreach($event->programItems as $item)
                    <li class="reveal">
                        <time>{{ $item->time_label }}</time>
                        <div><h3>{{ $item->title }}</h3><p>{{ $item->description }}</p></div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="rsvp-section" id="rsvp" aria-labelledby="rsvpTitle">
            <div class="rsvp-intro reveal">
                <p class="eyebrow">Your reply</p>
                <h2 id="rsvpTitle">Will we see you<br>under the lights?</h2>
                <p>{{ $guest ? 'This invitation was prepared for '.$guest->full_name.'.' : 'Tell us if you can make it. Every answer is saved securely for the host.' }}</p>
            </div>

            <div class="rsvp-card reveal">
                @if(session('rsvp_success'))
                    <div class="form-notice success" role="status">{{ session('rsvp_success') }}</div>
                @endif
                @if($errors->any())
                    <div class="form-notice error" role="alert">
                        <strong>Please check your response.</strong>
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('rsvp.store') }}" method="post" novalidate>
                    @csrf
                    <input type="hidden" name="invite_token" value="{{ $guest?->token }}">
                    <div class="trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div class="field-grid">
                        <label>Full name <input type="text" name="full_name" value="{{ old('full_name', $guest?->full_name) }}" required autocomplete="name"></label>
                        <label>Email <input type="email" name="email" value="{{ old('email', $guest?->email) }}" required autocomplete="email"></label>
                    </div>

                    <fieldset class="choice-field">
                        <legend>Can you join us?</legend>
                        <div class="attendance-options">
                            @foreach(['attending' => 'Absolutely', 'maybe' => 'Not sure yet', 'declined' => 'Celebrating from afar'] as $value => $label)
                                <label><input type="radio" name="attendance" value="{{ $value }}" @checked(old('attendance') === $value) required><span>{{ $label }}</span></label>
                            @endforeach
                        </div>
                    </fieldset>

                    <label>Number attending
                        <select name="guest_count" required>
                            @foreach(range(1, 10) as $count)<option value="{{ $count }}" @selected((int) old('guest_count', 1) === $count)>{{ $count }}</option>@endforeach
                        </select>
                    </label>

                    @foreach($event->questions as $question)
                        <div class="dynamic-question">
                            @if($question->type === 'textarea')
                                <label>{{ $question->prompt }} @if($question->is_required)<span>*</span>@endif
                                    <textarea name="questions[{{ $question->id }}]" rows="4" @required($question->is_required)>{{ old('questions.'.$question->id) }}</textarea>
                                </label>
                            @elseif($question->type === 'text')
                                <label>{{ $question->prompt }} @if($question->is_required)<span>*</span>@endif
                                    <input type="text" name="questions[{{ $question->id }}]" value="{{ old('questions.'.$question->id) }}" @required($question->is_required)>
                                </label>
                            @elseif($question->type === 'select')
                                <label>{{ $question->prompt }} @if($question->is_required)<span>*</span>@endif
                                    <select name="questions[{{ $question->id }}]" @required($question->is_required)>
                                        <option value="">Choose one</option>
                                        @foreach($question->options ?? [] as $option)<option @selected(old('questions.'.$question->id) === $option)>{{ $option }}</option>@endforeach
                                    </select>
                                </label>
                            @else
                                <fieldset class="choice-field"><legend>{{ $question->prompt }} @if($question->is_required)<span>*</span>@endif</legend>
                                    <div class="stacked-options">
                                        @foreach($question->options ?? [] as $option)
                                            <label><input type="{{ $question->type === 'checkbox' ? 'checkbox' : 'radio' }}" name="questions[{{ $question->id }}]{{ $question->type === 'checkbox' ? '[]' : '' }}" value="{{ $option }}" @checked(in_array($option, (array) old('questions.'.$question->id, []), true)) @required($question->is_required && $question->type !== 'checkbox')><span>{{ $option }}</span></label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endif
                        </div>
                    @endforeach

                    <label>A note for {{ $event->celebrant_name }}
                        <textarea name="message" rows="4" maxlength="2000">{{ old('message') }}</textarea>
                    </label>

                    <label class="consent"><input type="checkbox" name="email_consent" value="1" @checked(old('email_consent')) required><span>I agree to receive invitation updates and event reminders by email. I can unsubscribe at any time.</span></label>
                    <button class="button button-dark" type="submit">Send my RSVP</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div><span>{{ $event->celebrant_name }}</span><strong>{{ $event->event_at->timezone($event->timezone)->format('d.m.Y') }}</strong></div>
        <p>Made for one unforgettable night. <a href="{{ route('admin.login') }}">Host login</a></p>
    </footer>
</body>
</html>
