<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'seat_row',
        'seat_number',
        'is_reserved',
    ];

    protected $casts = [
        'is_reserved' => 'bool',
    ];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_reserved', false);
    }

    public function label(): string
    {
        return sprintf('%s%s', $this->seat_row, $this->seat_number);
    }
}
