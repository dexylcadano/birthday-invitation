<div class="rsvp-card">
                @if(session('rsvp_success'))
                    <div class="form-notice success" role="status">{{ session('rsvp_success') }}</div>
                @endif
                @if($errors->any())
                    <div class="form-notice error" role="alert">
                        <strong>Please check your response.</strong>
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif


                <form id="rsvp-form" action="{{ route('rsvp.store') }}" method="post" novalidate>
                    @csrf
                    <input type="hidden" name="invite_token" value="{{ old('invite_token', $guest?->token) }}">
                    <div class="trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div class="field-grid">
                        <label>Full name <input type="text" maxlength="150" name="full_name" value="{{ old('full_name', $guest?->full_name) }}" required autocomplete="name"></label>
                        <label>Email <input type="email" maxlength="190" name="email" value="{{ old('email', $guest?->email) }}" required autocomplete="email"></label>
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
