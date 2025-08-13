<?php

namespace App\Livewire\TimeSlots;

use App\Models\TimeSlot;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Auth;

class ManageTimeSlots extends Component
{
    #[Rule(['required', 'date'])]
    public $date;

    #[Rule(['required', 'date_format:H:i'])]
    public $start_time;

    #[Rule(['required', 'date_format:H:i', 'after:start_time'])]
    public $end_time;

    public $selectedTimeSlot;

    public $editing = false;

    public function render()
    {
        $timeSlots = Auth::user()->doctor->timeSlots()->orderBy('date')->orderBy('start_time')->get();
        return view('livewire.time-slots.manage-time-slots', [
            'timeSlots' => $timeSlots,
        ]);
    }

    public function createTimeSlot()
    {
        $this->validate();

        // Prevent overlapping time slots
        $overlapping = Auth::user()->doctor->timeSlots()
            ->where('date', $this->date)
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('start_time', '<', $this->end_time)
                          ->where('end_time', '>', $this->start_time);
                });
                if ($this->selectedTimeSlot) {
                    $query->where('id', '!=', $this->selectedTimeSlot->id);
                }
            })
            ->exists();

        if ($overlapping) {
            $this->addError('start_time', 'The time slot overlaps with an existing one.');
            return;
        }

        TimeSlot::updateOrCreate(
            ['id' => $this->selectedTimeSlot ? $this->selectedTimeSlot->id : null],
            [
                'doctor_id' => Auth::user()->doctor->id,
                'date' => $this->date,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'is_available' => true, // Assuming new slots are available by default
            ]
        );

        $this->reset(['date', 'start_time', 'end_time', 'selectedTimeSlot', 'editing']);
    }

    public function editTimeSlot(TimeSlot $timeSlot)
    {
        $this->selectedTimeSlot = $timeSlot;
        $this->date = $timeSlot->date;
        $this->start_time = $timeSlot->start_time;
        $this->end_time = $timeSlot->end_time;
        $this->editing = true;
    }

    public function deleteTimeSlot(TimeSlot $timeSlot)
    {
        $timeSlot->delete();
    }
}
