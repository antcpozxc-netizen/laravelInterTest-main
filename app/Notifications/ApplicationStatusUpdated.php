<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class ApplicationStatusUpdated extends Notification
{
    use Queueable;

    protected $application;

    public function __construct($application)
    {
        $this->application = $application->load('program');
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Your application for "' . $this->application->program->title . '" has been updated to "' . $this->application->status . '"',
            'application_id' => $this->application->application_id,
            'url' => route('intern.view-auth_status', [
                'status' => $this->application->status,
                'id' => $this->application->application_id,
            ]),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => 'Your application for "' . $this->application->program->title . '" has been updated to "' . $this->application->status . '"',
            'application_id' => $this->application->application_id,
            'url' => route('intern.view-auth_status', [
                'status' => $this->application->status,
                'id' => $this->application->application_id,
            ]),
        ]);
    }
}
