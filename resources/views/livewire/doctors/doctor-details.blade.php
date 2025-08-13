<div>
    @if ($doctor)
        <h1 class="text-2xl font-bold">{{ $doctor->user->name }}</h1>
        <p class="text-gray-600">{{ $doctor->specialization->name }}</p>
        <p>{{ $doctor->bio }}</p>
        <p>Consultation Type: {{ $doctor->consultation_type }}</p>
        <p>Location: {{ $doctor->location }}</p>
        <p>Pricing: ${{ $doctor->pricing }}</p>

        <h2 class="text-xl font-semibold mt-6">Available Time Slots</h2>
        @if ($timeSlots->count() > 0)
            <ul>
                @foreach ($timeSlots as $slot)
                    <li class="mb-2">
                        {{ \Carbon\Carbon::parse($slot->date)->format('M d, Y') }} from {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} to {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                        <button wire:click="bookAppointment({{ $slot->id }})" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded">
                            Book Now
                        </button>
                    </li>
                @endforeach
            </ul>
            {{ $timeSlots->links() }}
        @else
            <p>No available time slots found for this doctor.</p>
        @endif

        <h2 class="text-xl font-semibold mt-6">Reviews</h2>
        @if ($doctor->reviews->count() > 0)
            <ul>
                @foreach ($doctor->reviews as $review)
                    <li><strong>{{ $review->patient->user->name }}:</strong> {{ $review->comment }} (Rating: {{ $review->rating }})</li>
                @endforeach
            </ul>
        @else
            <p>No reviews yet for this doctor.</p>
        @endif

    @endif
</div>
<div>
    {{-- Be like water. --}}
</div>
