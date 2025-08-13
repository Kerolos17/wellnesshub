<div class="bg-white rounded-lg shadow-md p-4 flex flex-col justify-between">
    <div>
        <h3 class="text-lg font-semibold text-gray-900">{{ $doctor->user->name }}</h3>
        <p class="text-sm text-gray-600">{{ $doctor->specialization->name ?? 'General Practitioner' }}</p>
        <p class="text-sm text-gray-600">{{ $doctor->location }}</p>
        @if($doctor->pricing)
            <p class="text-sm text-gray-700 mt-2">Price: ${{ number_format($doctor->pricing, 2) }}</p>
        @endif
        @if($doctor->bio)
            <p class="text-sm text-gray-800 mt-2">{{ Str::limit($doctor->bio, 100) }}</p>
        @endif
    </div>
    <div class="mt-4">
        <a href="{{ route('doctors.show', $doctor) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:border-indigo-300 focus:ring active:bg-indigo-300 transition ease-in-out duration-150">View Profile</a>
    </div>
</div>
<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
</div>