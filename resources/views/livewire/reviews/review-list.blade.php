<div>
    @if ($averageRating)
        <h2>Average Rating: {{ number_format($averageRating, 1) }} / 5</h2>
    @else
        <h2>No reviews yet.</h2>
    @endif

    @if ($reviews->count() > 0)
        <h3>Reviews:</h3>
        <ul>
            @foreach ($reviews as $review)
                <li>Patient: {{ $review->patient->user->name }} - Rating: {{ $review->rating }}/5</li>
                <li>Comment: {{ $review->comment }}</li>
            @endforeach
        </ul>
    @endif
</div>
<div>
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
</div>
