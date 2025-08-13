<div>
    <h2>All Notifications</h2>

    <button wire:click="markAllAsRead">Mark all as read</button>

    <ul>
        @forelse ($notifications as $notification)
            <li>
                <h3>{{ $notification->title }}</h3>
                <p>{{ $notification->message }}</p>
                @if (!$notification->is_read)
                    <span>Unread</span>
                @endif
            </li>
        @empty
            <li>No notifications yet.</li>
        @endforelse
    </ul>

    {{ $notifications->links() }}
</div>


<div>
    {{-- Success is as dangerous as failure. --}}
</div>
