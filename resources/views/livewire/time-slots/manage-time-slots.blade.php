<div>
    <h2>Manage Time Slots</h2>

    {{-- Form to Add/Edit Time Slot --}}
    <form wire:submit.prevent="{{ $editingTimeSlot ? 'updateTimeSlot' : 'createTimeSlot' }}">
        <h3>{{ $editingTimeSlot ? 'Edit Time Slot' : 'Add New Time Slot' }}</h3>
        <div>
            <label for="date">Date:</label>
            <input type="date" id="date" wire:model="date" required>
            @error('date') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="start_time">Start Time:</label>
            <input type="time" id="start_time" wire:model="start_time" required>
            @error('start_time') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="end_time">End Time:</label>
            <input type="time" id="end_time" wire:model="end_time" required>
            @error('end_time') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
        <button type="submit">{{ $editingTimeSlot ? 'Update Time Slot' : 'Add Time Slot' }}</button>
        @if ($editingTimeSlot)
            <button type="button" wire:click="cancelEdit">Cancel</button>
        @endif
    </form>

    {{-- List of Time Slots --}}
    <h3>Your Time Slots</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($timeSlots as $timeSlot)
                <tr wire:key="{{ $timeSlot->id }}">
                    <td>{{ \Carbon\Carbon::parse($timeSlot->date)->format('Y-m-d') }}</td>
                    <td>{{ \Carbon\Carbon::parse($timeSlot->start_time)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($timeSlot->end_time)->format('H:i') }}</td>
                    <td>{{ $timeSlot->is_available ? 'Yes' : 'No' }}</td>
                    <td>
                        <button wire:click="editTimeSlot({{ $timeSlot->id }})">Edit</button>
                        <button wire:click="deleteTimeSlot({{ $timeSlot->id }})" onclick="return confirm('Are you sure you want to delete this time slot?')">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Simple Calendar View Helper (using Alpine.js) --}}
    {{-- This is a basic example. A full calendar would require more complex logic. --}}
    <div x-data="{ currentDate: new Date(), daysInMonth: [] }" x-init="
        function getDaysInMonth(year, month) {
            return new Date(year, month + 1, 0).getDate();
        }
        function generateCalendar() {
            let year = currentDate.getFullYear();
            let month = currentDate.getMonth();
            let numDays = getDaysInMonth(year, month);
            daysInMonth = Array.from({ length: numDays }, (_, i) => i + 1);
        }
        generateCalendar();
    ">
        <h4>Calendar Helper</h4>
        <div class="flex justify-between items-center">
            <button @click="currentDate.setMonth(currentDate.getMonth() - 1); generateCalendar()">Prev</button>
            <span x-text="currentDate.toLocaleString('default', { month: 'long', year: 'numeric' })"></span>
            <button @click="currentDate.setMonth(currentDate.getMonth() + 1); generateCalendar()">Next</button>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center">
            <template x-for="day in daysInMonth" :key="day">
                <div x-text="day"></div>
            </template>
        </div>
    </div>
</div>
<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
</div>
