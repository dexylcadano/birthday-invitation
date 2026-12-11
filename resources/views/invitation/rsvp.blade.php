<div class="rsvp-card">
    @if(session('rsvp_success'))
        <div class="form-notice success" role="status" tabindex="-1">
            Thank you! Your attendance has been added to the guest list.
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
        <div class="rsvp-field-grid">
            <label>
                Full name
                <input name="full_name" value="{{ old('full_name') }}" required maxlength="150" autocomplete="name">
            </label>
            <label>
                Cellphone number
                <input name="cellphone_number" value="{{ old('cellphone_number') }}" required maxlength="30" inputmode="tel" autocomplete="tel" placeholder="e.g. +63 912 345 6789">
            </label>
        </div>
        <fieldset class="rsvp-attendance">
            <legend>Will you attend the birthday celebration?</legend>
            <div class="rsvp-attendance-options">
                <label>
                    <input type="radio" name="attendance" value="attending" @checked(old('attendance') === 'attending') required>
                    <span>Yes, I can attend</span>
                </label>
                <label>
                    <input type="radio" name="attendance" value="declined" @checked(old('attendance') === 'declined') required>
                    <span>No, I cannot attend</span>
                </label>
            </div>
        </fieldset>
        <button class="button" type="submit">Send my RSVP</button>
    </form>
</div>
