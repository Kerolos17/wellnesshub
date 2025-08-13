<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class PatientDashboard extends Component
{
    public $upcomingAppointments;

    public function render()
    {
        return view('livewire.patient-dashboard');
    }
}
