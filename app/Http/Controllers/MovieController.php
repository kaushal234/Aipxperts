<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Repositories\MovieRepository;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function __construct(
        private readonly MovieRepository $movies
    ) {
    }

    public function index(): View
    {
        $movies = $this->movies->allWithAvailability();

        return view('movies.index', compact('movies'));
    }

    public function show(Movie $movie): View
    {
        $movie = $this->movies->loadSeatMap($movie);
        $seatMap = $movie->seats->groupBy('seat_row');

        return view('movies.show', [
            'movie' => $movie,
            'seatMap' => $seatMap,
        ]);
    }
}
