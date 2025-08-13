php
<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'patient'; // Default role

    public function render(): \Illuminate\View\View
    {
        return view('livewire.auth.register');
    }

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:doctor,patient'], // Include role in validation
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'], // Assign the selected role
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Handle role-based redirection after registration
        if ($user->role === 'doctor') {
            $this->redirect(route('doctor.dashboard'), navigate: true);
        } else {
            $this->redirect(route('patient.dashboard'), navigate: true);
        }
    }
}
