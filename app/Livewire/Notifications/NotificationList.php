<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationList extends Component
{
    use WithPagination;

    public function render()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(10);

        return view('livewire.notifications.notification-list', [
            'notifications' => $notifications,
        ]);
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->dispatch('$refresh');
    }
}
