<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentListPatient extends Component
{
    public $upcomingAppointments;
    public $pastAppointments;

    public function mount()
    {
        $patientId = Auth::user()->patient->id;
        $now = Carbon::now();

        $this->upcomingAppointments = Appointment::where('patient_id', $patientId)
            ->where('date', '>=', $now->toDateString())
            ->where('status', '!=', 'cancelled')
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();

        $this->pastAppointments = Appointment::where('patient_id', $patientId)
            ->where(function ($query) use ($now) {
                $query->where('date', '<', $now->toDateString())
                      ->orWhere(function ($query) use ($now) {
                          $query->where('date', '=', $now->toDateString())
                                ->where('time', '<', $now->toTimeString());
                      });
            })
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
    }

    public function cancelAppointment($appointmentId)
    {
        $appointment = Appointment::findOrFail($appointmentId);

        if ($appointment->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        if ($appointment->status === 'upcoming' && Carbon::parse($appointment->date . ' ' . $appointment->time)->isFuture()) {
            $appointment->status = 'cancelled';
            $appointment->save();
            session()->flash('message', 'Appointment cancelled successfully.');
            $this->mount(); // Refresh the lists
        } else {
            session()->flash('error', 'Cannot cancel this appointment.');
        }
    }

    public function render()
    {
        return view('livewire.appointments.appointment-list-patient');
    }
}
