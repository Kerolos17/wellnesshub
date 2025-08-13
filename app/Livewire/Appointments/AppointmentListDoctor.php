<?php

namespace App\Livewire\Appointments;

use Livewire\Component;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AppointmentListDoctor extends Component
{
    public $todayAppointments = [];
    public $upcomingAppointments = [];

    public function mount()
    {
        $this->loadAppointments();
    }

    public function loadAppointments()
    {
        $doctor = Auth::user()->doctor;

        $today = Carbon::today();

        $this->todayAppointments = $doctor->appointments()
            ->whereDate('date', $today)
            ->orderBy('time')
            ->get();

        $this->upcomingAppointments = $doctor->appointments()
            ->whereDate('date', '>', $today)
            ->orderBy('date')
            ->orderBy('time')
            ->get();
    }

    public function updateAppointmentStatus(Appointment $appointment, $status)
    {
        $appointment->status = $status;
        $appointment->save();
        $this->loadAppointments(); // Refresh the lists
    }
    public function render()
    {
        return view('livewire.appointments.appointment-list-doctor');
    }
}
