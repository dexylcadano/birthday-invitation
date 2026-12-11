@php
    $entryErrors = $errors->getBag($formErrorBag);
    $entryValues = [
        'time_label' => $entry?->time_label,
        'title' => $entry?->title,
        'description' => $entry?->description,
        'sort_order' => $entry?->sort_order ?? $defaultOrder ?? 0,
    ];

    if ($entryErrors->any()) {
        foreach ($entryValues as $name => $value) {
            $input = old($name, $value);
            $entryValues[$name] = is_scalar($input) ? $input : '';
        }
    }
@endphp

@if($entryErrors->any())
    <div class="form-notice error" role="alert">
        <ul>
            @foreach($entryErrors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="admin-grid two">
    <label>Time
        <input name="time_label" value="{{ $entryValues['time_label'] }}" maxlength="255" placeholder="e.g. 7:00 PM" required>
    </label>
    <label>Display order
        <input type="number" name="sort_order" value="{{ $entryValues['sort_order'] }}" min="0" max="65535" step="1" required>
    </label>
</div>
<label>Title
    <input name="title" value="{{ $entryValues['title'] }}" maxlength="255" required>
</label>
<label>Sub-flow bullets <small>(one per line)</small>
    <textarea name="description" rows="4" maxlength="2000" placeholder="Welcome remarks&#10;Introduce the celebrant&#10;Raise a toast">{{ $entryValues['description'] }}</textarea>
</label>
