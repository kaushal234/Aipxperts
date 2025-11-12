<?php

namespace App\Livewire;

use App\Models\Movie;
use App\Models\Seat;
use Livewire\Component;

class SeatMap extends Component
{
    public Movie $movie;
    public array $selectedSeats = [];
    public int $maxSeats = 3;

    protected $listeners = [
        'resetSelection' => 'resetSelection',
    ];

    public function mount(Movie $movie, int $maxSeats = 3): void
    {
        $this->movie = $movie->load(['seats' => function ($q) {
            $q->orderBy('seat_row')->orderBy('seat_number');
        }]);
        $this->maxSeats = $maxSeats;
    }

    public function toggleSeat(int $seatId): void
    {
        $seat = Seat::query()->where('movie_id', $this->movie->id)->findOrFail($seatId);
        if ($seat->is_reserved) {
            return;
        }
        if (in_array($seatId, $this->selectedSeats, true)) {
            $this->selectedSeats = array_values(array_diff($this->selectedSeats, [$seatId]));
        } else {
            if (count($this->selectedSeats) >= $this->maxSeats) {
                return;
            }
            $this->selectedSeats[] = $seatId;
        }
        $this->dispatch('seat-selection-updated', seats: $this->selectedSeats);
    }

    public function resetSelection(): void
    {
        $this->selectedSeats = [];
        $this->dispatch('seat-selection-updated', seats: $this->selectedSeats);
    }

    public function refreshSeats(): void
    {
        $this->movie->load('seats');
        // Drop any now-reserved seats from selection
        $nowReserved = $this->movie->seats->whereIn('id', $this->selectedSeats)->where('is_reserved', true)->pluck('id')->all();
        if ($nowReserved) {
            $this->selectedSeats = array_values(array_diff($this->selectedSeats, $nowReserved));
            $this->dispatch('seat-selection-updated', seats: $this->selectedSeats);
        }
    }

    public function render()
    {
        $seatMap = $this->movie->seats->groupBy('seat_row');
        return view('livewire.seat-map', [
            'seatMap' => $seatMap,
            'selectedSeats' => $this->selectedSeats,
        ]);
    }
}
