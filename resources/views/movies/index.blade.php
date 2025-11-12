<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Now Showing') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($movies as $movie)
                    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition hover:shadow-lg">
                        <img
                            class="h-48 w-full object-cover"
                            src="{{ $movie->poster_url ?? 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=800&q=80' }}"
                            alt="{{ $movie->title }}"
                        >
                        <div class="space-y-4 p-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $movie->title }}
                                </h3>
                                @if ($movie->duration_minutes)
                                    <p class="text-sm text-gray-500">
                                        {{ $movie->duration_minutes }} mins
                                    </p>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600">
                                {{ $movie->description }}
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                    {{ $movie->available_seats_count }} Seats Available
                                </span>
                                <a
                                    href="{{ route('movies.show', $movie) }}"
                                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                                >
                                    View Seats
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

