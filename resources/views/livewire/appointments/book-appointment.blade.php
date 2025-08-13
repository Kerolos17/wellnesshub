<div>
    <h2>Confirm Appointment Details</h2>

    @if ($doctor && $timeSlot)
        <p><strong>Doctor:</strong> {{ $doctor->user->name }} ({{ $doctor->specialization->name }})</p>
        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($timeSlot->date)->format('Y-m-d') }}</p>
        <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($timeSlot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($timeSlot->end_time)->format('H:i') }}</p>
        <p><strong>Appointment Type:</strong> {{ $appointmentType }}</p>

        <button wire:click="confirmBooking">Confirm Booking</button>
    @else
        <p>Loading appointment details...</p>
    @endif

    @error('timeSlotId') <span class="text-red-500">{{ $message }}</span> @enderror
</div>
