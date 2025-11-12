<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\BookingServiceContract;
use App\Models\Booking;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingServiceContract $bookingService
    ) {
    }

    public function index(Request $request): View
    {
        $query = Booking::with(['user', 'movie', 'seat'])->latest('booked_at');

        if ($request->filled('movie')) {
            $query->whereHas('movie', function ($q) use ($request) {
                $q->where('slug', $request->string('movie')->toString());
            });
        }

        $bookings = $query->paginate(20)->withQueryString();
        $movies = Movie::orderBy('title')->get(['id', 'title', 'slug']);

        return view('admin.bookings.index', compact('bookings', 'movies'));
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $this->bookingService->cancelBooking($booking);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', "Booking {$booking->reference} removed.");
    }
}
