<div>
    <h1 class="text-2xl font-bold mb-4">Find a Doctor</h1>

    {{-- Search and Filter Form --}}
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search by name, specialization, or location..." class="form-input rounded-md shadow-sm mt-1 block w-full">
        {{-- Add specialization and location filter dropdowns here later --}}
    </div>

    {{-- Doctor List --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($doctors as $doctor)
            <x-doctors.doctor-card :doctor="$doctor" />
        @endforeach
    </div>
    {{ $doctors->links() }}
</div>
