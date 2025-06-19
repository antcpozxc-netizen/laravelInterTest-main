<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class ApplicationSubmitted extends Notification
{
    use Queueable;

    protected $intern;

    public function __construct($intern)
    {
        $this->intern = $intern;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "📥 Intern {$this->intern->firstname} submitted an application.",
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => "📥 Intern {$this->intern->firstname} submitted an application.",
        ]);
    }
}
