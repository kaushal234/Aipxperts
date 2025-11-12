<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ $movie->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-6">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">
                            {{ __('Select Your Seat') }}
                        </h3>
                        @livewire('seat-map', ['movie' => $movie, 'maxSeats' => 3])
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">
                            {{ __('Booking Details') }}
                        </h3>

                        <form method="POST" action="{{ route('movies.bookings.store', $movie) }}" class="space-y-4" id="booking-form">
                            @csrf
                            <input type="hidden" name="seat_ids" id="seat_ids" value="">

                            <div>
                                <label class="block text-sm font-medium text-gray-700" for="name">
                                    {{ __('Full Name') }}
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', auth()->user()?->name) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700" for="email">
                                    {{ __('Email Address') }}
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', auth()->user()?->email) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700" for="phone">
                                    {{ __('Phone Number') }}
                                </label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="text"
                                    value="{{ old('phone', auth()->user()?->phone) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <span id="seat-selection-label" class="text-sm text-gray-600">
                                    {{ __('Selected Seats: none') }}
                                </span>
                                @error('seat_ids')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                {{ __('Confirm Booking') }}
                            </button>

                            @guest
                                <p class="text-sm text-gray-600">
                                    {{ __('Want to track your bookings later?') }}
                                    <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                                        {{ __('Log in or create an account.') }}
                                    </a>
                                </p>
                            @endguest
                        </form>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">
                            {{ __('Movie Synopsis') }}
                        </h3>
                        <p class="text-sm text-gray-600">
                            {{ $movie->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script></script>
</x-app-layout>

