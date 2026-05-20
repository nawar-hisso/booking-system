<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hotel extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'city',
        'country',
        'rating',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    protected static function booted(): void
    {
        // when a hotel is soft-deleted, soft-delete its rooms too.
        // the FK already cascades on a hard delete, so we only act here for the soft case.
        static::deleting(function (Hotel $hotel) {
            if (! $hotel->isForceDeleting()) {
                $hotel->rooms()->delete();
            }
        });
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
