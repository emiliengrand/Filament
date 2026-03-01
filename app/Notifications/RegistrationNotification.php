<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrationNotification extends Notification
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

        return (new MailMessage)
            ->subject("Confirmation — {$event->title}")
            ->greeting("Bonjour {$this->registration->guest_name},")
            ->line("Ta réponse a bien été enregistrée pour l’événement : {$event->title}.")
            ->line($this->registration->is_attending ? "Tu as indiqué venir." : "Tu as indiqué ne pas venir.")
            ->line("Merci !");
    }
}