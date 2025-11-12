<?php

namespace App\Services;

use App\Contracts\BookingServiceContract;
use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BookingService implements BookingServiceContract
{
    private function generateReference(): string
    {
        // ULID is practically unique and sortable; cast to uppercase string
        return strtoupper((string) Str::ulid());
    }
    public function __construct(
        private readonly Mailer $mailer
    ) {
    }

    public function bookSeat(?User $user, Movie $movie, Seat $seat, array $customerData): Booking
    {
        if ($seat->movie_id !== $movie->id) {
            throw new RuntimeException('Seat does not belong to the selected movie.');
        }

        return DB::transaction(function () use ($user, $movie, $seat, $customerData) {
            $seat = Seat::query()->lockForUpdate()->findOrFail($seat->id);

            if ($seat->is_reserved) {
                throw new RuntimeException('Seat is no longer available.');
            }

            $seat->update(['is_reserved' => true]);

            $booking = Booking::create([
                'reference' => $this->generateReference(),
                'user_id' => $user?->id,
                'movie_id' => $movie->id,
                'seat_id' => $seat->id,
                'name' => $customerData['name'],
                'email' => $customerData['email'],
                'phone' => $customerData['phone'] ?? $user?->phone,
                'status' => Booking::STATUS_CONFIRMED,
                'booked_at' => now(),
            ])->load(['movie', 'seat', 'user']);

            $this->mailer->to($booking->email)->send(new BookingConfirmed($booking));

            return $booking;
        });
    }

    public function bookSeats(?User $user, Movie $movie, array $seats, string $name, string $email, ?string $phone = null): array
    {
        return DB::transaction(function () use ($user, $movie, $seats, $name, $email, $phone) {
            $reference = $this->generateReference();
            $count = 0;

            foreach ($seats as $seat) {
                if ($seat->movie_id !== $movie->id) {
                    throw new RuntimeException('One or more seats do not belong to the selected movie.');
                }
            }

            // Lock seats and validate availability first
            $lockedSeats = Seat::query()->whereIn('id', array_map(fn ($s) => $s->id, $seats))->lockForUpdate()->get();
            if ($lockedSeats->count() !== count($seats)) {
                throw new RuntimeException('One or more seats could not be locked.');
            }
            if ($lockedSeats->contains(fn ($s) => $s->is_reserved)) {
                throw new RuntimeException('One or more selected seats are no longer available.');
            }

            foreach ($lockedSeats as $locked) {
                $locked->update(['is_reserved' => true]);
                Booking::create([
                    'reference' => $reference,
                    'user_id' => $user?->id,
                    'movie_id' => $movie->id,
                    'seat_id' => $locked->id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone ?? $user?->phone,
                    'status' => Booking::STATUS_CONFIRMED,
                    'booked_at' => now(),
                ]);
                $count++;
            }

            // Send a single confirmation email for the group with the first booking context
            $first = Booking::where('reference', $reference)->with(['movie', 'seat', 'user'])->first();
            if ($first) {
                $this->mailer->to($email)->send(new BookingConfirmed($first));
            }

            return ['reference' => $reference, 'count' => $count];
        });
    }

    public function cancelBooking(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->isCancelled()) {
                return $booking;
            }

            $booking->seat()->update(['is_reserved' => false]);

            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            return $booking->fresh(['seat', 'movie', 'user']);
        });
    }
}
