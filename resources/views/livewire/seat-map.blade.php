<div wire:poll.2s="refreshSeats">
    <div class="mb-6 flex items-center gap-4 text-sm">
        <div class="flex items-center gap-2">
            <span class="h-5 w-5 rounded bg-green-500"></span>
            <span>{{ __('Available') }}</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="h-5 w-5 rounded bg-red-500"></span>
            <span>{{ __('Booked') }}</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="h-5 w-5 rounded bg-indigo-500"></span>
            <span>{{ __('Selected') }}</span>
        </div>
        <div class="ms-auto text-sm text-gray-600">
            {{ __('Selected:') }} <span class="font-semibold">{{ count($selectedSeats) }}</span> / {{ $maxSeats }}
        </div>
    </div>

    <div class="overflow-x-auto">
        <div class="flex justify-center">
            <div class="space-y-3">
                @foreach ($seatMap as $row => $seats)
                    <div class="flex items-center gap-3">
                        <div class="w-6 text-sm font-medium text-gray-500">
                            {{ $row }}
                        </div>
                        <div class="flex gap-2">
                            @foreach ($seats as $seat)
                                @php
                                    $isSelected = in_array($seat->id, $selectedSeats, true);
                                @endphp
                                <button
                                    type="button"
                                    wire:click="toggleSeat({{ $seat->id }})"
                                    @class([
                                        'h-10 w-10 rounded border text-sm font-semibold transition',
                                        'bg-red-500 text-white cursor-not-allowed opacity-70' => $seat->is_reserved,
                                        'bg-indigo-500 text-white hover:bg-indigo-600' => ! $seat->is_reserved && $isSelected,
                                        'bg-green-500 text-white hover:bg-green-600' => ! $seat->is_reserved && ! $isSelected,
                                    ])
                                    @disabled($seat->is_reserved)
                                >
                                    {{ $seat->seat_number }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('seat-selection-updated', (payload) => {
                const seats = payload.seats ?? [];
                const input = document.getElementById('seat_ids');
                if (input) {
                    input.value = seats.join(',');
                }
                const label = document.getElementById('seat-selection-label');
                if (label) {
                    label.textContent = `Selected Seats: ${seats.length ? seats.length : 'none'}`;
                }
            });
        });
    </script>
</div>
