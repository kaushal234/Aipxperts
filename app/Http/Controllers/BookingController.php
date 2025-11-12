<?php

namespace App\Http\Controllers;

use App\Contracts\BookingServiceContract;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Movie;
use App\Repositories\SeatRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use RuntimeException;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingServiceContract $bookingService,
        private readonly SeatRepository $seats
    ) {
    }

    public function store(StoreBookingRequest $request, Movie $movie): RedirectResponse
    {
        $validated = $request->validated();
        $seatIds = collect(explode(',', (string) $validated['seat_ids']))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($seatIds->isEmpty() || $seatIds->count() > 3) {
            return back()->withErrors(['seat_ids' => 'Please select up to 3 seats.'])->withInput();
        }

        $seats = $movie->seats()->whereIn('id', $seatIds)->orderBy('seat_row')->orderBy('seat_number')->get();
        if ($seats->count() !== $seatIds->count()) {
            return back()->withErrors(['seat_ids' => 'Some selected seats are invalid.'])->withInput();
        }

        // Auto-create/login a customer account for guests so they can view bookings later
        $actingUser = $request->user();
        if (! $actingUser) {
            $existing = \App\Models\User::where('email', $validated['email'])->first();
            if ($existing) {
                // Trust-based auto-login for demo flow; in production use a magic link or OTP.
                Auth::login($existing);
                $actingUser = $existing;
            } else {
                $actingUser = \App\Models\User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'password' => bcrypt(Str::random(16)),
                    'email_verified_at' => now(),
                ]);
                $actingUser->assignRole('customer');
                Auth::login($actingUser);
            }
            // Regenerate session after login
            $request->session()->regenerate();
        }

        try {
            $group = $this->bookingService->bookSeats(
                $actingUser,
                $movie,
                $seats->all(),
                name: $validated['name'],
                email: $validated['email'],
                phone: $validated['phone'] ?? $actingUser?->phone,
            );
        } catch (RuntimeException $exception) {
            return back()
                ->withErrors(['seat_ids' => $exception->getMessage()])
                ->withInput();
        }

        $message = "Booked {$group['count']} seat(s) for {$movie->title}! Reference: {$group['reference']}";

        return redirect()
            ->route('bookings.index')
            ->with('status', $message);
    }
}
