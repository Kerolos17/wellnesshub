<div>
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <button @click="open = !open" class="relative flex items-center p-2 text-gray-600 rounded-md hover:bg-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.405L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            @if ($unreadNotificationCount > 0)
                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $unreadNotificationCount }}</span>
            @endif
        </button>

        <div x-show="open" class="absolute right-0 z-10 w-64 mt-2 overflow-hidden bg-white rounded-md shadow-lg">
            <div class="py-2">
                @forelse ($notifications as $notification)
                    <a href="#" wire:click.prevent="markAsRead('{{ $notification->id }}')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        {{ $notification->title }}
                    </a>
                @empty
                    <div class="px-4 py-2 text-sm text-gray-700">No new notifications.</div>
                @endforelse
            </div>
            <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-sm text-center text-gray-700 bg-gray-50 hover:bg-gray-100">View All Notifications</a>
        </div>
    </div>
</div>
