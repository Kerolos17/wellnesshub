<div>
    <h2 class="text-2xl font-semibold mb-4">Today's Appointments</h2>
    @if ($todayAppointments->count())
        <ul class="space-y-4">
            @foreach ($todayAppointments as $appointment)
                <li class="bg-white p-4 shadow rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-lg font-semibold">{{ $appointment->patient->user->name }}</p>
                            <p class="text-gray-600">{{ $appointment->date->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</p>
                            <p class="text-gray-600">Type: {{ ucfirst($appointment->appointment_type) }}</p>
                            <p class="text-gray-600">Status: {{ ucfirst($appointment->status) }}</p>
                        </div>
                        <div>
                            @if ($appointment->status === 'pending')
                                <button wire:click="confirmAppointment({{ $appointment->id }})" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">Confirm</button>
                                <button wire:click="cancelAppointment({{ $appointment->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Cancel</button>
                            @elseif ($appointment->status === 'confirmed')
                                <button wire:click="completeAppointment({{ $appointment->id }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Complete</button>
                                <button wire:click="cancelAppointment({{ $appointment->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Cancel</button>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p>No appointments scheduled for today.</p>
    @endif

    <h2 class="text-2xl font-semibold mt-8 mb-4">Upcoming Appointments</h2>
    @if ($upcomingAppointments->count())
        <ul class="space-y-4">
            @foreach ($upcomingAppointments as $appointment)
                <li class="bg-white p-4 shadow rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-lg font-semibold">{{ $appointment->patient->user->name }}</p>
                            <p class="text-gray-600">{{ $appointment->date->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</p>
                            <p class="text-gray-600">Type: {{ ucfirst($appointment->appointment_type) }}</p>
                            <p class="text-gray-600">Status: {{ ucfirst($appointment->status) }}</p>
                        </div>
                        <div>
                            @if ($appointment->status === 'pending')
                                <button wire:click="confirmAppointment({{ $appointment->id }})" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">Confirm</button>
                                <button wire:click="cancelAppointment({{ $appointment->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Cancel</button>
                            @elseif ($appointment->status === 'confirmed')
                                <button wire:click="cancelAppointment({{ $appointment->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Cancel</button>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p>No upcoming appointments.</p>
    @endif
</div>
<div>
    {{-- The Master doesn't talk, he acts. --}}
</div>
