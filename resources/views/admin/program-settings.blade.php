<section class="admin-section" id="program-manager" aria-labelledby="program-settings-title">
    <div class="admin-section-heading">
        <div>
            <h2 id="program-settings-title">Program Flow</h2>
            <p>Lower display numbers appear first on the invitation.</p>
        </div>
    </div>

    <div class="manager-list">
        @forelse($event->programItems as $item)
            <article class="manager-card" aria-label="{{ $item->title }}">
                <form class="admin-form compact" action="{{ route('admin.program.update', $item, absolute: false) }}" method="post">
                    @csrf
                    @method('put')
                    @include('admin.program-fields', ['entry' => $item, 'formErrorBag' => 'program-'.$item->id])
                    <button class="admin-button primary" type="submit">Save entry</button>
                </form>
                <form action="{{ route('admin.program.destroy', $item, absolute: false) }}" method="post" data-confirm="Remove this entry from the invitation program?">
                    @csrf
                    @method('delete')
                    <button class="admin-button danger" type="submit" aria-label="Remove {{ $item->title }}">Remove entry</button>
                </form>
            </article>
        @empty
            <p>No program entries yet.</p>
        @endforelse
    </div>

    <details class="create-panel" @if($errors->getBag('program-create')->any()) open @endif>
        <summary>Add a program entry</summary>
        <form class="admin-form compact" action="{{ route('admin.program.store', $event, absolute: false) }}" method="post">
            @csrf
            @include('admin.program-fields', [
                'entry' => null,
                'formErrorBag' => 'program-create',
                'defaultOrder' => min(65535, ($event->programItems->max('sort_order') ?? 0) + 10),
            ])
            <button class="admin-button primary" type="submit">Add entry</button>
        </form>
    </details>
</section>
