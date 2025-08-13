<?php

namespace App\Livewire\Appointments;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\TimeSlot;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BookAppointment extends Component
{
    public $doctorId;
    public $timeSlotId;
    public $doctor;
    public $timeSlot;

    public function mount($doctorId, $timeSlotId)
    {
        $this->doctorId = $doctorId;
        $this->timeSlotId = $timeSlotId;
        $this->doctor = Doctor::findOrFail($doctorId);
        $this->timeSlot = TimeSlot::where('id', $timeSlotId)
                                  ->where('doctor_id', $doctorId)
                                  ->where('is_available', true)
                                  ->firstOrFail();
    }

    public function bookAppointment()
    {
        // Prevent double booking
        if (Appointment::where('patient_id', Auth::id())
            ->where('date', $this->timeSlot->date)
            ->where('time', $this->timeSlot->start_time) // Assuming appointment time is the start time of the slot
            ->exists()) {
            throw ValidationException::withMessages(['time_slot_id' => 'You already have an appointment at this time.']);
        }

        // Create the appointment
        $appointment = Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $this->doctorId,
            'appointment_type' => $this->doctor->consultation_type, // Or allow patient to choose if doctor offers both
            'date' => $this->timeSlot->date,
            'time' => $this->timeSlot->start_time,
            'status' => 'pending', // Or 'confirmed' depending on workflow
            'payment_status' => 'unpaid',
        ]);

        // Mark the time slot as unavailable
        $this->timeSlot->update(['is_available' => false]);

        // Redirect to payment page (implement payment form later)
        return redirect()->route('payment.form', ['appointmentId' => $appointment->id]);
    }

    public function render()
    {
        return view('livewire.appointments.book-appointment');
    }
}
