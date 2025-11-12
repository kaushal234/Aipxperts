<?php

namespace App\Contracts;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\User;

interface BookingServiceContract
{
    public function bookSeat(?User $user, Movie $movie, Seat $seat, array $customerData): Booking;

    public function cancelBooking(Booking $booking): Booking;

    /**
     * Book multiple seats atomically; returns summary [reference, count].
     *
     * @param  array<int, Seat>  $seats
     * @return array{reference:string,count:int}
     */
    public function bookSeats(?User $user, Movie $movie, array $seats, string $name, string $email, ?string $phone = null): array;
}
