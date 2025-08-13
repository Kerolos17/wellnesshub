<div>
    <h2>Upcoming Appointments</h2>
    @forelse ($upcomingAppointments as $appointment)
        <div>
            <p>Doctor: {{ $appointment->doctor->user->name }}</p>
            <p>Specialization: {{ $appointment->doctor->specialization->name }}</p>
            <p>Date: {{ $appointment->date }}</p>
            <p>Time: {{ $appointment->time }}</p>
            <p>Type: {{ $appointment->appointment_type }}</p>
            <p>Status: {{ $appointment->status }}</p>
            @if ($appointment->status === 'scheduled')
                <button wire:click="cancelAppointment({{ $appointment->id }})">Cancel</button>
            @endif
        </div>
    @empty
        <p>No upcoming appointments.</p>
    @endforelse

    <h2>Past Appointments</h2>
    @forelse ($pastAppointments as $appointment)
        <div>
            <p>Doctor: {{ $appointment->doctor->user->name }}</p>
            <p>Date: {{ $appointment->date }}</p>
            <p>Time: {{ $appointment->time }}</p>
            <p>Status: {{ $appointment->status }}</p>
        </div>
    @empty
        <p>No past appointments.</p>
    @endforelse
</div>
