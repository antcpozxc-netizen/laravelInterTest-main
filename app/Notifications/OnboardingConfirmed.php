<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class OnboardingConfirmed extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $schedule;

    public function __construct($schedule)
    {
        $this->schedule = $schedule->load('application.program');
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'You have confirmed attendance for the onboarding of "' .
                ($this->schedule->application->program->title ?? 'your program') . '"',
            'application_id' => $this->schedule->application->application_id,
            'url' => url('/intern/orientation'),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => 'You have confirmed attendance for the onboarding of "' .
                ($this->schedule->application->program->title ?? 'your program') . '"',
            'application_id' => $this->schedule->application->application_id,
            'url' => url('/intern/orientation'),
        ]);
    }
}
