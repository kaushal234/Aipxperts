<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Admin • Bookings Overview') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                {{ __('Movie / Seat') }}
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                {{ __('Customer') }}
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                {{ __('Contact') }}
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                {{ __('Booked At') }}
                            </th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    <div class="font-medium text-gray-900">
                                        {{ $booking->movie->title }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Seat {{ $booking->seat->label() }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    <div class="font-medium text-gray-900">
                                        {{ $booking->name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Account: {{ $booking->user?->name ?? 'Guest' }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    <div>{{ $booking->email }}</div>
                                    @if ($booking->phone)
                                        <div class="text-xs text-gray-500">{{ $booking->phone }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-600">
                                    {{ $booking->booked_at->format('d M Y, h:i A') }}
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                            onclick="return confirm('{{ __('Delete this booking?') }}')"
                                        >
                                            {{ __('Delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                    {{ __('No bookings found yet.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

