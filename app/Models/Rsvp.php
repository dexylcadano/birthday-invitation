<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rsvp extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['email_consent' => 'boolean'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(RsvpAnswer::class);
    }
}
