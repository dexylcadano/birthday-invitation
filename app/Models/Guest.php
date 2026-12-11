<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guest extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Guest $guest): void {
            if ($guest->email) {
                $guest->email = Str::lower($guest->email);
            }
        });
        static::updating(function (Guest $guest): void {
            if ($guest->isDirty('email') && $guest->email) {
                $guest->email = Str::lower($guest->email);
            }
        });
    }
}
