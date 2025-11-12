<?php

namespace App\Repositories;

use App\Models\Movie;
use App\Models\Seat;

class SeatRepository
{
    public function findForMovie(Movie $movie, int $seatId): Seat
    {
        return $movie->seats()->whereKey($seatId)->firstOrFail();
    }
}
