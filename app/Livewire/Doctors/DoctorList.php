<?php

namespace App\Livewire\Doctors;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\Specialization;
use Livewire\WithPagination;

class DoctorList extends Component
{
    use WithPagination;

    public $search = '';
    public $specialization = '';
    public $location = '';
    public $specializations;

    public function mount()
    {
        $this->specializations = Specialization::all();
    }

    public function render()
    {
        $doctors = Doctor::with('specialization', 'user')
            ->whereHas('user', function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->specialization, fn ($query) => $query->where('specialization_id', $this->specialization))
            ->when($this->location, fn ($query) => $query->where('location', 'like', '%' . $this->location . '%'))
            ->paginate(10);

        return view('livewire.doctors.doctor-list', [
            'doctors' => $doctors,
        ]);
    }
}
