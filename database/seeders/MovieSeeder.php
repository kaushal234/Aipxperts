<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Seat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Kantara 1',
                'description' => 'An epic tale of culture, faith, and tradition.',
                'poster_url' => 'https://images.unsplash.com/photo-1524985069026-dd778a71c7b4',
                'duration_minutes' => 150,
            ],
            [
                'title' => 'Kantara 2',
                'description' => 'The much-awaited sequel with higher stakes and deeper mysteries.',
                'poster_url' => 'https://images.unsplash.com/photo-1463107971871-fbac9ddb920f',
                'duration_minutes' => 165,
            ],
        ];

        foreach ($movies as $movieData) {
            $movie = Movie::updateOrCreate(
                ['slug' => Str::slug($movieData['title'])],
                array_merge($movieData, ['slug' => Str::slug($movieData['title'])])
            );

            if ($movie->seats()->exists()) {
                continue;
            }

            $seatRows = range('A', 'L');
            $seatNumbers = range(1, 10);

            $seatPayload = [];

            foreach ($seatRows as $row) {
                foreach ($seatNumbers as $number) {
                    $seatPayload[] = [
                        'movie_id' => $movie->id,
                        'seat_row' => $row,
                        'seat_number' => $number,
                        'is_reserved' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            Seat::insert($seatPayload);
        }
    }
}
