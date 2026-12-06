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
                        <label>Cellphone number <input type="tel" maxlength="30" name="cellphone_number" value="{{ old('cellphone_number', $guest?->rsvp?->cellphone_number) }}" required autocomplete="tel" inputmode="tel" placeholder="e.g. +63 912 345 6789"></label>
                        <label class="field-wide">Email <input type="email" maxlength="190" name="email" value="{{ old('email', $guest?->email) }}" required autocomplete="email"></label>
                    </div>

                    <fieldset class="choice-field">
                        <legend>Will you attend the birthday celebration?</legend>
                        <div class="attendance-options">
                            @foreach(['attending' => 'Yes, I can attend', 'declined' => 'No, I cannot attend'] as $value => $label)
                                <label><input type="radio" name="attendance" value="{{ $value }}" @checked(old('attendance', $guest?->rsvp?->attendance) === $value) required><span>{{ $label }}</span></label>
                            @endforeach
                        </div>
                    </fieldset>
                    <button class="button button-dark" type="submit">Send my RSVP</button>
                </form>
</div>
