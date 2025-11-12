<?php

namespace App\Repositories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Collection;

class MovieRepository
{
    public function allWithAvailability(): Collection
    {
        return Movie::withCount(['seats as available_seats_count' => function ($query) {
            $query->where('is_reserved', false);
        }])->orderBy('title')->get();
    }

    public function findWithSeats(string $slug): Movie
    {
        return Movie::with(['seats' => function ($query) {
            $query->orderBy('seat_row')->orderBy('seat_number');
        }, 'bookings' => function ($query) {
            $query->latest();
        }])->where('slug', $slug)->firstOrFail();
    }

    public function loadSeatMap(Movie $movie): Movie
    {
        return $movie->load([
            'seats' => function ($query) {
                $query->orderBy('seat_row')->orderBy('seat_number');
            },
        ]);
    }
}
