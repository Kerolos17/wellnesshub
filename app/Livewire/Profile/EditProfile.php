<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EditProfile extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $profile_photo;
    public $profile_photo_url;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->profile_photo_url = $user->profile_photo_path ? Storage::url($user->profile_photo_path) : null;
    }

    public function updatedProfilePhoto()
    {
        $this->validate([
            'profile_photo' => 'image|max:1024', // 1MB Max
        ]);

        $this->profile_photo_url = $this->profile_photo->temporaryUrl();
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'profile_photo' => 'nullable|image|max:1024',
        ]);

        $user = Auth::user();
        $user->name = $this->name;
        $user->email = $this->email;

        if ($this->profile_photo) {
            if ($user->profile_photo_path) {
                Storage::delete($user->profile_photo_path);
            }
            $user->profile_photo_path = $this->profile_photo->store('profile-photos', 'public');
        }

        $user->save();

        session()->flash('message', 'Profile updated successfully.');
    }

    public function render()
    {
        return view('livewire.profile.edit-profile');
    }
}