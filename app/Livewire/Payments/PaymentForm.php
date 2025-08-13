<?php

namespace App\Livewire\Payments;

use Livewire\Component;
use App\Models\Appointment;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentForm extends Component
{
    public $appointmentId;
    protected $appointment;

    public function mount($appointmentId)
    {
        $this->appointmentId = $appointmentId;
        $this->appointment = Appointment::findOrFail($appointmentId);
    }

    public function redirectToStripeCheckout()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd', // Or your preferred currency
                    'product_data' => [
                        'name' => 'Appointment with Dr. ' . $this->appointment->doctor->user->name,
                    ],
                    'unit_amount' => $this->appointment->doctor->pricing * 100, // Amount in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success', ['appointmentId' => $this->appointmentId]), // Create a success route
            'cancel_url' => route('payment.cancel', ['appointmentId' => $this->appointmentId]), // Create a cancel route
            'metadata' => ['appointment_id' => $this->appointmentId],
        ]);

        return redirect()->to($session->url);
    }
    public function render()
    {
        return view('livewire.payments.payment-form');
    }
}
