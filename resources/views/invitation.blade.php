@php
    $eventDate = $event->event_at->copy()->timezone($event->timezone);
    $pageTitle = $event->title . ' · ' . $event->celebrant_name;
    $pageDescription = 'An evening of disco glamour celebrating ' . $event->celebrant_name . ' on ' . $eventDate->format('F j, Y') . '.';
    $shareImage = asset('images/ladyann%20coming%20soon.jpg');
    $shareImageAlt = 'Lady Ann Coming Soon birthday invitation artwork';
@endphp
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#780606"><meta name="description" content="{{ $pageDescription }}"><title>{{ $pageTitle }}</title>
<meta property="og:type" content="website">
<meta property="og:url" content="{{ route('invitation') }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:image" content="{{ $shareImage }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="3750">
<meta property="og:image:height" content="1969">
<meta property="og:image:alt" content="{{ $shareImageAlt }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="{{ $shareImage }}">
<meta name="twitter:image:alt" content="{{ $shareImageAlt }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,400;6..96,600&family=Great+Vibes&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/invitation.css', 'resources/js/invitation.js'])
<style>:root { --host-accent: #D9B66D; --host-secondary: #C7C9CE; }</style>
</head>
<body data-rsvp-feedback="{{ session('rsvp_success') || $errors->any() ? 'true' : 'false' }}" class="m-0 bg-cream font-body text-base text-burgundy leading-[1.7]">
<a class="skip" href="#invitation">Skip opening animation</a>
<section class="entrance" id="entrance" aria-labelledby="entrance-title">
<div class="entrance-frame"><p class="eyebrow">A LITTLE MYSTERY. A LOT OF GLAMOUR.</p><h1 id="entrance-title">YOU ARE <em>INVITED</em></h1>
<button class="envelope" id="open-envelope" aria-label="Open your birthday invitation"><span class="envelope-paper">
<span class="letter-corner letter-corner-tl" aria-hidden="true"></span><span class="letter-corner letter-corner-tr" aria-hidden="true"></span><span class="letter-corner letter-corner-bl" aria-hidden="true"></span><span class="letter-corner letter-corner-br" aria-hidden="true"></span>
<span class="letter-kicker">A private invitation</span>
<span class="letter-title">Save the date</span>
<span class="letter-ornament" aria-hidden="true"><i></i>✦<i></i></span>
<strong class="letter-date">{{ $eventDate->format('m') }}<span>·</span>{{ $eventDate->format('d') }}<span>·</span>{{ $eventDate->format('y') }}</strong>
<span class="letter-weekday">{{ $eventDate->format('l') }} <span aria-hidden="true">/</span> {{ $eventDate->format('F Y') }}</span>
<span class="letter-signoff">An evening to remember</span>
</span><span class="envelope-pocket"></span><span class="envelope-flap"></span><span class="seal"><svg class="seal-crest" viewBox="0 0 120 120" aria-hidden="true" focusable="false">
<defs>
<linearGradient id="wax-gold" x1="0" y1="0" x2=".85" y2="1"><stop stop-color="#e5c18a"/><stop offset=".2" stop-color="#9d6636"/><stop offset=".43" stop-color="#3c2110"/><stop offset=".7" stop-color="#b9854b"/><stop offset="1" stop-color="#4b2b19"/></linearGradient>
<radialGradient id="wax-center" cx=".38" cy=".28" r=".8"><stop stop-color="#6e4728"/><stop offset=".58" stop-color="#382010"/><stop offset="1" stop-color="#160b08"/></radialGradient>
<linearGradient id="crest-gold" x1="0" y1="0" x2=".7" y2="1"><stop stop-color="#f2d5a0"/><stop offset=".5" stop-color="#a8723b"/><stop offset="1" stop-color="#d7a96e"/></linearGradient>
<filter id="seal-shadow" x="-30%" y="-30%" width="160%" height="160%"><feDropShadow dx="1" dy="5" stdDeviation="3" flood-color="#000" flood-opacity=".85"/></filter>
<g id="laurel-branch" fill="url(#crest-gold)" stroke="#4b2a17" stroke-width=".4">
<path d="M58 96 Q20 85 28 42" fill="none" stroke="#c38c55" stroke-width="1.7"/>
<path d="M29 54 Q15 47 22 37 Q29 42 29 54 M27 62 Q13 57 17 47 Q26 51 27 62 M28 71 Q13 68 15 58 Q25 60 28 71 M32 79 Q17 79 18 69 Q27 70 32 79 M39 87 Q24 91 23 81 Q33 79 39 87 M49 93 Q37 101 32 92 Q40 86 49 93"/>
<path d="M28 53 Q27 40 37 38 Q37 47 28 53 M27 63 Q29 50 38 50 Q37 59 27 63 M29 72 Q33 60 42 62 Q39 70 29 72 M33 80 Q40 69 48 73 Q43 81 33 80 M40 88 Q48 78 55 84 Q49 91 40 88"/>
</g>
</defs>
<g filter="url(#seal-shadow)"><path d="M60 5 C90 3 114 29 113 59 C117 91 91 114 60 114 C27 116 6 92 6 61 C3 30 28 7 60 5Z" fill="url(#wax-gold)" stroke="#2d170e" stroke-width="2"/>
<circle cx="60" cy="60" r="48" fill="none" stroke="#e9bf83" stroke-width="1.2" opacity=".7"/>
<circle cx="60" cy="60" r="43" fill="none" stroke="#2a160d" stroke-width="3"/>
<circle cx="60" cy="60" r="40" fill="url(#wax-center)" stroke="#a67643" stroke-width="1.5"/>
<circle cx="60" cy="60" r="37" fill="none" stroke="#d7a66b" stroke-width=".7" opacity=".65"/>
<use href="#laurel-branch"/><use href="#laurel-branch" transform="translate(120 0) scale(-1 1)"/>
<path d="M60 43 Q62 55 76 60 Q62 64 60 77 Q57 64 44 60 Q57 56 60 43Z" fill="url(#crest-gold)" stroke="#4c2914" stroke-width=".7"/>
<path d="M43 99 Q60 89 77 99" fill="none" stroke="#bd874f" stroke-width="1"/></g>
</svg></span></button>
<p class="opening-hint">Click the envelope to open your invitation.</p><div class="entrance-glitter" aria-hidden="true"></div><p class="eyebrow small">FIFTY. FEARLESS. ICONIC</p></div></section>
<main id="invitation" tabindex="-1">
<section class="hero relative isolate overflow-hidden text-center">
<div class="hero-side" aria-hidden="true"><span>LET'S MAKE</span><span>MEMORIES</span></div>
<div class="rsvp-glitter hero-glitter" aria-hidden="true">
@for ($spark = 0; $spark < 48; $spark++)
<i style="--x: {{ 2 + (($spark * 47) % 96) }}%; --y: {{ ($spark * 31) % 68 }}%; --size: {{ 2 + ($spark % 4) }}px; --delay: -{{ ($spark * 7) % 13 }}s; --duration: {{ 9 + ($spark % 6) }}s; --drift: {{ (($spark * 19) % 55) - 27 }}px; --fall: {{ 18 + (($spark * 13) % 20) }}rem"></i>
@endfor
</div>
<article class="invitation-card reveal">
<svg class="card-ornament ornament-top" viewBox="0 0 300 36" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1"><path d="M8 26 Q65 26 88 19 Q114 4 135 18 L150 6 L165 18 Q186 4 212 19 Q235 26 292 26"/><path d="M35 30 Q91 30 112 20 Q127 12 137 25 L150 18 L163 25 Q173 12 188 20 Q209 30 265 30"/><path d="M150 6 V0 M143 10 L138 5 M157 10 L162 5"/></g><path d="M150 22 L154 28 L150 34 L146 28Z" fill="currentColor"/></svg>
<p class="eyebrow">YOU ARE INVITED TO</p>
<h2 class="celebrant">{{ $event->celebrant_name }}’s</h2>
<div class="milestone-heading flex items-center justify-center">
<div class="age">{{ $event->age }}<sup>{{ $event->age ? (($event->age % 100 >= 11 && $event->age % 100 <= 13) ? 'th' : ([1 => 'st', 2 => 'nd', 3 => 'rd'][$event->age % 10] ?? 'th')) : '' }}</sup></div>
<p class="birthday-title">Birthday<br><em>Celebration</em></p>
</div>
<div class="date-line"><span>{{ strtoupper($eventDate->format('F')) }}</span><strong>{{ $eventDate->format('d') }}</strong><span>{{ $eventDate->format('Y') }}</span></div>
<p class="hero-venue">{{ $event->venue_name }} · {{ $event->venue_address }}</p>

<svg class="card-ornament ornament-bottom" viewBox="0 0 300 36" aria-hidden="true"><path d="M12 12 Q78 12 112 24 Q132 33 150 20 Q168 33 188 24 Q222 12 288 12 M95 12 Q130 9 150 20 Q170 9 205 12" fill="none" stroke="currentColor"/><path d="M150 8 L155 15 L150 22 L145 15Z" fill="currentColor"/></svg>
<div class="card-glitter" aria-hidden="true"></div>
</article>
@if($event->hero_image)
<figure class="celebrant-portrait"><div><img src="{{ asset('storage/'.$event->hero_image) }}" alt="{{ $event->hero_image_alt ?: $event->celebrant_name }}" style="object-position: {{ $event->portrait_x }}% {{ $event->portrait_y }}%; transform: scale({{ $event->portrait_scale }});"></div></figure>
@endif
<div class="hero-caption"><span class="script">{{ $event->headline ?: "You're on the list." }}</span><p>Fifty years of making statements, breaking boundaries, and living life unapologetically.</p>
<p>Tonight, we celebrate a woman who was never meant to blend in, but was always born to stand out.</p>
<p>An evening of glamour, music, laughter, and unforgettable moments awaits.</p>
<p>Because darling, fifty has never looked this fabulous!</p></div>
</section>
<section class="countdown-section reveal" aria-labelledby="countdown-title">
<div class="countdown-stage grid grid-cols-1 items-center gap-12">
<div class="countdown-marquee"><p class="eyebrow" id="countdown-title">NEXT STOP: THE DANCE FLOOR</p><div id="countdown" class="countdown flex justify-center" data-target="{{ $eventDate->toIso8601String() }}" data-timezone="{{ $event->timezone }}"><div><strong id="days">—</strong><span>DAYS</span></div><div data-clock><strong id="hours">—</strong><span>HOURS</span></div><div data-clock><strong id="minutes">—</strong><span>MINUTES</span></div><div data-clock><strong id="seconds">—</strong><span>SECONDS</span></div></div><p id="countdown-note" class="muted">{{ $eventDate->format('F j, Y · g:i A') }}</p></div>
</div>
<div class="party-ribbon" aria-hidden="true"><div><span>MUSIC &nbsp; ✦ &nbsp; MEMORIES &nbsp; ✦ &nbsp; A LITTLE DRAMA &nbsp; ✦ &nbsp; A LOT OF GLAMOUR &nbsp; ✦ &nbsp; </span><span>MUSIC &nbsp; ✦ &nbsp; MEMORIES &nbsp; ✦ &nbsp; A LITTLE DRAMA &nbsp; ✦ &nbsp; A LOT OF GLAMOUR &nbsp; ✦ &nbsp; </span></div></div>
</section>
<section class="details-section section-pad reveal grid grid-cols-1 tablet:grid-cols-2 items-center gap-8 tablet:gap-16" aria-labelledby="details-title">
<div class="rsvp-glitter details-glitter" aria-hidden="true">
@for ($spark = 0; $spark < 48; $spark++)
<i style="--x: {{ 2 + (($spark * 47) % 96) }}%; --y: {{ ($spark * 31) % 68 }}%; --size: {{ 2 + ($spark % 4) }}px; --delay: -{{ ($spark * 7) % 13 }}s; --duration: {{ 9 + ($spark % 6) }}s; --drift: {{ (($spark * 19) % 55) - 27 }}px; --fall: {{ 18 + (($spark * 13) % 20) }}rem"></i>
@endfor
</div>
<div class="details-heading"><p class="eyebrow">SAVE THE DATE</p><h2 id="details-title"><span class="details-title-line">Lady Ann's Moment.</span><span class="details-title-line"> <em>Everyone's Celebration</em></span></h2><span class="big-sparkle" aria-hidden="true">✧</span></div>
<div class="event-ticket relative min-w-0"><div class="ticket-header flex items-center justify-between gap-4"><span>YOUR NIGHT TO REMEMBER</span><span aria-hidden="true">✦</span></div><dl class="event-details"><div><dt>THE DATE</dt><dd>{{ $eventDate->format('F d, Y') }}</dd></div><div><dt>THE TIME</dt><dd>{{ $eventDate->format('g:i A') }}</dd></div><div><dt>THE PLACE</dt><dd>{{ $event->venue_name }}<small>{{ $event->venue_address }}</small></dd></div>@if($event->maps_url && preg_match('~^https?://~i', $event->maps_url))<div><dt>FIND US</dt><dd><a href="{{ $event->maps_url }}" target="_blank" rel="noopener noreferrer">View venue location</a></dd></div>@endif</dl><div class="ticket-footer flex items-center justify-between gap-4"><span class="ticket-barcode" aria-hidden="true"></span><span>LET'S MAKE MEMORIES</span></div></div>
</section>
<style>
.program-flow::before{display:none}.dress-section{position:relative;overflow:hidden}.section-glitter{z-index:1}
.dress-section{background:radial-gradient(ellipse at 75% 20%,#79121a 0%,#43050b 58%,#260307 100%);padding:clamp(4rem,8vw,8rem) 6%;color:#fff8ef}.dress-inner{max-width:1180px;margin:auto;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(2rem,4vw,4rem);align-items:center}.dress-copy .eyebrow{color:#e4bd70;letter-spacing:.2em}.dress-copy h2{font-family:var(--font-display,serif);font-size:clamp(2.5rem,5vw,5rem);line-height:1.05;margin:1rem 0 1.5rem}.dress-copy h2 em{color:#e6c27a}.dress-copy p{font-size:1.05rem;line-height:1.75;max-width:38rem}.dress-award{border-block:1px solid #c69a51;padding:1.3rem 0;margin:1.8rem 0}.dress-award h3{color:#e6c27a;letter-spacing:.14em;font-size:1rem;margin:0 0 .5rem}.dress-award p{margin:0}.dress-poster{margin:0;padding:0;border:0;background:transparent;box-shadow:none}.dress-poster img{display:block;width:100%;height:auto}.dress-poster figcaption{text-align:center;color:#e6c27a;font-size:.78rem;letter-spacing:.17em;text-transform:uppercase;padding:1rem .5rem .4rem}@media(max-width:767px){.dress-inner{grid-template-columns:1fr}.dress-poster{max-width:450px;width:100%;justify-self:center}.dress-section{padding:4rem 6%}.dress-poster{width:calc(100% + 8vw);max-width:none;margin-inline:-4vw;padding:0}.dress-poster figcaption{font-size:.75rem}}
</style>
<section class="dress-section reveal" aria-labelledby="dress-title">
<div class="rsvp-glitter section-glitter" aria-hidden="true">
@for ($spark = 0; $spark < 48; $spark++)
<i style="--x: {{ 2 + (($spark * 47) % 96) }}%; --y: {{ ($spark * 31) % 68 }}%; --size: {{ 2 + ($spark % 4) }}px; --delay: -{{ ($spark * 7) % 13 }}s; --duration: {{ 9 + ($spark % 6) }}s; --drift: {{ (($spark * 19) % 55) - 27 }}px; --fall: {{ 18 + (($spark * 13) % 20) }}rem"></i>
@endfor
</div>
<div class="dress-inner"><div class="dress-copy"><p class="eyebrow">DRESS CODE · RETRO PARTY</p><h2 id="dress-title">The celebration <em>doesn’t end there!</em></h2>
<p>Get ready for an exciting evening filled with <strong>Raffles, Games &amp; Fabulous Prizes!</strong></p>
<p>And there’s more…</p><div class="dress-award"><h3>✦ BEST DRESSED AWARD</h3><p>One distinguished gentleman and one elegant lady will take home the spotlight!</p></div>
<p>So dress to impress, bring your festive spirit, and get ready for a night of surprises, fun, and unforgettable moments!</p></div>
<figure class="dress-poster"><a href="/images/Neon%20Madonna%20Retro%20Party%20Poster.png" target="_blank" rel="noopener noreferrer" aria-label="Open dress code poster full size"><img src="/images/Neon%20Madonna%20Retro%20Party%20Poster.png" alt="Neon Madonna retro party dress-code inspiration"></a><figcaption>Dress to impress · Tap image to enlarge</figcaption></figure></div>
</section>
<section id="program" class="program-section section-pad relative overflow-hidden" aria-labelledby="program-title">
<div class="rsvp-glitter section-glitter" aria-hidden="true">
@for ($spark = 0; $spark < 48; $spark++)
<i style="--x: {{ 2 + (($spark * 47) % 96) }}%; --y: {{ ($spark * 31) % 68 }}%; --size: {{ 2 + ($spark % 4) }}px; --delay: -{{ ($spark * 7) % 13 }}s; --duration: {{ 9 + ($spark % 6) }}s; --drift: {{ (($spark * 19) % 55) - 27 }}px; --fall: {{ 18 + (($spark * 13) % 20) }}rem"></i>
@endfor
</div>
<header class="program-heading text-center">
<p class="eyebrow">{{ strtoupper($event->celebrant_name) }} · THE BIRTHDAY CELEBRATION</p>
<h2 id="program-title">Program <em>flow.</em></h2>
<p class="script">One unforgettable night.</p>
<p class="program-intro">{{ $eventDate->format('F d, Y') }}</p>
</header>
<ol class="program-flow">
@foreach($event->programItems as $item)
    @php
        $lines = preg_split('/\R/u', $item->description ?? '');
        $bullets = array_filter(array_map('trim', $lines), fn (string $line) => $line !== '');
    @endphp
    <li class="program-flow-item">
        <span class="program-flow-time">{{ $item->time_label }}</span>
        <div class="program-flow-body">
            <h3>{{ $item->title }}</h3>
            @if($bullets)
                <ul>
                    @foreach($bullets as $bullet)
                        <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </li>
@endforeach
</ol>
</section>
<section class="rsvp-section section-pad reveal grid grid-cols-1 tablet:grid-cols-[.9fr_1.1fr] gap-8 tablet:gap-20" id="rsvp" aria-labelledby="rsvp-title">
<div class="rsvp-glitter" aria-hidden="true">
@for ($spark = 0; $spark < 48; $spark++)
<i style="--x: {{ 2 + (($spark * 47) % 96) }}%; --y: {{ ($spark * 31) % 68 }}%; --size: {{ 2 + ($spark % 4) }}px; --delay: -{{ ($spark * 7) % 13 }}s; --duration: {{ 9 + ($spark % 6) }}s; --drift: {{ (($spark * 19) % 55) - 27 }}px; --fall: {{ 18 + (($spark * 13) % 20) }}rem"></i>
@endfor
</div>
<div class="rsvp-intro rsvp-editorial">
<p class="eyebrow">SAVE YOUR SPOT ON THE DANCE FLOOR</p>
<span class="rsvp-copy-ornament" aria-hidden="true"><i></i>✦<i></i></span>
<h2 class="rsvp-copy-title" id="rsvp-title">Confirm your<br><em>attendance below.</em></h2>
<p class="rsvp-copy-note">Submit again with the same full name and cellphone number to update your RSVP.</p>
</div>
@include('invitation.rsvp')
</section>
<footer><span class="script">See you under the disco ball.</span><p>{{ strtoupper($eventDate->format('F d, Y')) }} · A NIGHT TO REMEMBER</p><p><a href="{{ route('admin.login') }}">Host login</a></p></footer>
</main>
@if(session('rsvp_success') && in_array(session('rsvp_attendance'), ['attending', 'declined'], true))
<dialog id="rsvp-confirmation" class="rsvp-confirmation" aria-labelledby="rsvp-confirmation-title" aria-describedby="rsvp-confirmation-message">
<div class="rsvp-confirmation-content">
<p class="eyebrow">YOUR RESPONSE IS IN</p>
<h2 id="rsvp-confirmation-title">Thank you for responding!</h2>
<p id="rsvp-confirmation-message">{{ session('rsvp_attendance') === 'attending' ? 'We look forward to seeing you at the celebration.' : 'We appreciate you letting us know. You will be missed!' }}</p>
@if(session('rsvp_attendance') === 'attending')
<p class="rsvp-confirmation-date">{{ $eventDate->format('F j, Y · g:i A') }}</p>
@endif
<form method="dialog"><button class="rsvp-confirmation-close" type="submit">Close</button></form>
</div>
</dialog>
@endif
<div class="music-player" id="music-player" hidden>
<audio id="invitation-music" src="{{ asset('Madonna - Material Girl (Lyrics) Cause we are living in a material world.mp3') }}" loop preload="none"></audio>
<span class="music-record" aria-hidden="true"></span>
<button class="music-control" type="button" aria-label="Play background music" aria-controls="invitation-music" title="Play background music">
<svg class="music-icon-play" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5v14l11-7z" fill="currentColor"/></svg>
<svg class="music-icon-pause" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 5h4v14H7zm6 0h4v14h-4z" fill="currentColor"/></svg>
</button>
<span class="sr-only" role="status"></span>
</div>
<noscript><style>.entrance{display:none}.reveal{opacity:1;transform:none}</style><p class="noscript-notice">JavaScript enhances the opening animation and countdown. All invitation details remain available on this page.</p></noscript>
</body></html>
