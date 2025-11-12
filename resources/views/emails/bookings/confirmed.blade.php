<x-mail::message>
# Your Ticket Is Confirmed

Hi {{ $booking->name }},

Your booking for **{{ $booking->movie->title }}** is confirmed. Here are the details:

- **Reference:** {{ $booking->reference }}
- **Seat:** {{ $booking->seat->label() }}
- **Show Date:** {{ $booking->booked_at->format('d M Y, h:i A') }}

<x-mail::button :url="config('app.url') . '/my-bookings'">
Manage Booking
</x-mail::button>

If you did not make this booking, please contact our support team immediately.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
