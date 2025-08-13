<div>
    <form wire:submit.prevent="updateProfile">
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" wire:model="name">
            @error('name') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" wire:model="email">
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="profile_photo_path">Profile Photo:</label>
            <input type="file" id="profile_photo_path" wire:model="newProfilePhoto">
            @error('newProfilePhoto') <span>{{ $message }}</span> @enderror

            @if ($newProfilePhoto)
                <img src="{{ $newProfilePhoto->temporaryUrl() }}" alt="Profile Photo Preview">
            @elseif ($user->profile_photo_path)
                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Current Profile Photo">
            @endif
        </div>

        <button type="submit">Update Profile</button>
    </form>

    @if (session()->has('message'))
        <div>
            {{ session('message') }}
        </div>
    @endif
</div>


<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
</div>
