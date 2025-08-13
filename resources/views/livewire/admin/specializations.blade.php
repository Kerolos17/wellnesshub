<div>
    <h2 class="text-2xl font-semibold mb-4">Manage Specializations</h2>

    <form wire:submit.prevent="{{ $editingSpecializationId ? 'updateSpecialization' : 'createSpecialization' }}" class="mb-6">
        <div class="flex items-center">
            <input type="text" wire:model.live="name" placeholder="Specialization Name" class="border p-2 rounded mr-2 w-full">
            @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
            <button type="submit" class="bg-blue-500 text-white p-2 rounded">
                {{ $editingSpecializationId ? 'Update' : 'Add' }} Specialization
            </button>
            @if ($editingSpecializationId)
                <button type="button" wire:click="cancelEdit" class="bg-gray-500 text-white p-2 rounded ml-2">Cancel</button>
            @endif
        </div>
    </form>

    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">Name</th>
                <th class="py-2 px-4 border-b">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($specializations as $specialization)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $specialization->name }}</td>
                    <td class="py-2 px-4 border-b">
                        <button wire:click="editSpecialization({{ $specialization->id }})" class="bg-yellow-500 text-white p-1 rounded text-sm">Edit</button>
                        <button wire:click="deleteSpecialization({{ $specialization->id }})" onclick="confirm('Are you sure you want to delete this specialization?') || event.stopImmediatePropagation()" class="bg-red-500 text-white p-1 rounded text-sm ml-2">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


<div>
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
</div>
