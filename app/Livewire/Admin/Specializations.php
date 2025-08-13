<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Specialization;
use Livewire\WithPagination;

class Specializations extends Component
{
    use WithPagination;

    public $name = '';
    public $selectedSpecializationId = null;

    protected $rules = [
        'name' => 'required|unique:specializations,name',
    ];

    public function render()
    {
        return view('livewire.admin.specializations', [
            'specializations' => Specialization::paginate(10),
        ]);
    }

    public function createSpecialization()
    {
        $this->validate();

        Specialization::create(['name' => $this->name]);

        $this->reset('name');
        session()->flash('message', 'Specialization created successfully.');
    }

    public function editSpecialization($id)
    {
        $specialization = Specialization::findOrFail($id);
        $this->selectedSpecializationId = $specialization->id;
        $this->name = $specialization->name;
    }

    public function updateSpecialization()
    {
        $this->validate([
            'name' => 'required|unique:specializations,name,' . $this->selectedSpecializationId,
        ]);

        $specialization = Specialization::findOrFail($this->selectedSpecializationId);
        $specialization->update(['name' => $this->name]);

        $this->reset(['name', 'selectedSpecializationId']);
        session()->flash('message', 'Specialization updated successfully.');
    }

    public function deleteSpecialization($id)
    {
        Specialization::findOrFail($id)->delete();
        session()->flash('message', 'Specialization deleted successfully.');
    }

    public function cancelEdit()
    {
        $this->reset(['name', 'selectedSpecializationId']);
    }

    public function resetPage()
    {
        $this->gotoPage(1);
    }
}
