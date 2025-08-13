<?php

namespace App\Livewire\Reviews;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReviewForm extends Component
{
    use AuthorizesRequests;

    public $appointmentId;
    public $rating;
    public $comment;
    public $appointment;

    public function mount($appointmentId)
    {
        $this->appointmentId = $appointmentId;
        $this->appointment = Appointment::findOrFail($appointmentId);
        $this->authorize('review', $this->appointment); // Ensure the user can review this appointment
    }

    protected function rules()
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'appointmentId' => [
                'required',
                Rule::exists('appointments', 'id')->where('status', 'completed'),
            ],
        ];
    }

    public function render()
    {
        return view('livewire.reviews.review-form');
    }
}
