<?php

namespace App\Livewire\Doctors;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\TimeSlot;
use Carbon\Carbon;

class DoctorDetails extends Component
{
    public Doctor $doctor;
    public $availableTimeSlots = [];

    public function mount(Doctor $doctor)
    {
        $this->doctor = $doctor->load(['user', 'specialization']);
        $this->loadAvailableTimeSlots();
    }



    public function render()
    {
        return view('livewire.doctors.doctor-details');
    }
}
