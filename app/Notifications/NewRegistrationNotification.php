<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewRegistrationNotification extends Notification
{
    public function __construct(public Registration $registration)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->registration->event;

        $who = trim(($this->registration->guest_name ?? '') . ' <' . ($this->registration->guest_email ?? '') . '>');
        $who = $who !== '<>' ? $who : 'Invité';

        return (new MailMessage)
            ->subject("Nouvelle réponse — {$event->title}")
            ->greeting("Bonjour,")
            ->line("Nouvelle réponse reçue pour : {$event->title}")
            ->line("Invité : {$who}")
            ->line("Présence : " . ($this->registration->is_attending ? 'OUI' : 'NON'))
            ->line("Contraintes : " . ($this->registration->dietary_info ?: '—'));
    }
}