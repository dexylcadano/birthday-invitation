<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsvpAnswer extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['answer' => 'array'];
    }

    public function rsvp(): BelongsTo
    {
        return $this->belongsTo(Rsvp::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(RsvpQuestion::class, 'rsvp_question_id');
    }
}
