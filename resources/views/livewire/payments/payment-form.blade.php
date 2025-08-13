<div>
    @if ($appointment)
        <h2>Payment Details</h2>
        <p>Appointment with Dr. {{ $appointment->doctor->user->name }} on {{ $appointment->date }} at {{ $appointment->time }}</p>
        <p>Amount: ${{ number_format($appointment->doctor->pricing, 2) }}</p>

        <button wire:click="checkout">Pay with Stripe</button>

        @if (session('error'))
            <div style="color: red;">
                {{ session('error') }}
            </div>
        @endif
    @else
        <p>Appointment details not found.</p>
    @endif
</div>
