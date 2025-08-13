<div>
    <h2>Leave a Review</h2>

    <form wire:submit.prevent="submitReview">
        <div>
            <label for="rating">Rating:</label>
            <select wire:model="rating" id="rating">
                <option value="">Select Rating</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            @error('rating') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="comment">Comment:</label>
            <textarea wire:model="comment" id="comment"></textarea>
            @error('comment') <span class="error">{{ $message }}</span> @enderror
        </div>
        <button type="submit">Submit Review</button>
    </form>
</div>
