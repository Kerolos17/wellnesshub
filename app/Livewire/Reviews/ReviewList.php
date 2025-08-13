<?php

namespace App\Livewire\Reviews;

use Livewire\Component;
use App\Models\Review;

class ReviewList extends Component
{
    public $doctor;
    public $reviews;
    public $averageRating;

    public function mount($doctor)
    {
        $this->doctor = $doctor;
        $this->loadReviews();
    }

    public function loadReviews()
    {
        $this->reviews = $this->doctor->reviews()->latest()->get();
        $this->averageRating = $this->reviews->avg('rating');
    }

    public function render()
    {
        return view('livewire.reviews.review-list');
    }
}
