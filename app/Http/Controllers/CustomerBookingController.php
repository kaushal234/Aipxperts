<?php

namespace App\Http\Controllers;

use App\Contracts\BookingServiceContract;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerBookingController extends Controller
{
    public function __construct(
        private readonly BookingServiceContract $bookingService
    ) {
    }

    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['movie', 'seat'])
            ->latest('booked_at')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $this->bookingService->cancelBooking($booking);

        return redirect()
            ->route('bookings.index')
            ->with('status', "Booking {$booking->reference} has been cancelled.");
    }
}
