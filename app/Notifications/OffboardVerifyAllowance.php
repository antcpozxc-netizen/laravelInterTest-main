<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class OffboardVerifyAllowance extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $offboard;

    public function __construct($offboard)
    {
        $this->offboard = $offboard->load('application.program');
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Your allowance report has been submitted. Please wait for verification and approval.',
            'application_id' => $this->offboard->application->application_id,
            'url' => route('intern.offboard.index'),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => 'Your allowance report has been submitted. Please wait for verification and approval.',
            'application_id' => $this->offboard->application->application_id,
            'url' => route('intern.offboard.index'),
        ]);
    }
}
