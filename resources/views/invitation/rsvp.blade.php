<div class="rsvp-card">
    @if(session('rsvp_success'))
        <div class="form-notice success" role="status" tabindex="-1">
            Thank you! Your RSVP has been saved.
        </div>
    @endif

    @if($errors->any())
        <div class="form-notice error" role="alert" tabindex="-1">
            <strong>Please check your RSVP details.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="rsvp-form" action="{{ route('rsvp.store') }}" method="post">
        @csrf
        <div hidden><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="rsvp-field-grid">
            <label>
                Full name
                <input type="text" maxlength="150" name="full_name" value="{{ is_string(old('full_name')) ? old('full_name') : '' }}" required autocomplete="name">
            </label>
            <div class="rsvp-phone-field">
                <label>
                    Cellphone number
                    <input type="tel" name="cellphone_number" value="{{ is_string(old('cellphone_number')) ? old('cellphone_number') : '' }}"
                        required autocomplete="tel" inputmode="tel" pattern="{{ $mobileNumberPattern }}"
                        placeholder="e.g. +63 912 345 6789" title="Use a Philippine mobile number, such as 0917 123 4567 or +63 917 123 4567."
                        aria-describedby="rsvp-cellphone-hint" @error('cellphone_number') aria-invalid="true" @enderror>
                </label>
                <small id="rsvp-cellphone-hint">Philippine mobile number, e.g. 0917 123 4567.</small>
            </div>
        </div>

        <fieldset class="rsvp-attendance">
            <legend>Will you attend the birthday celebration?</legend>
            <div class="rsvp-attendance-options">
                @foreach(['attending' => 'Yes, I can attend', 'declined' => 'No, I cannot attend'] as $value => $label)
                    <label>
                        <input type="radio" name="attendance" value="{{ $value }}" @checked(old('attendance') === $value) required>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <button class="button button-dark" type="submit">Send my RSVP</button>
    </form>
</div>
