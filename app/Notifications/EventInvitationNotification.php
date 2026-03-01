<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EventInvitationNotification extends Notification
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
            ->subject("Invitation — {$event->title}")
            ->greeting("Bonjour {$this->registration->guest_name},")
            ->line("Tu es invité(e) à l’événement : {$event->title}.")
            ->line("Merci de confirmer ta présence (OUI / NON) via le lien ci-dessous :")
            ->action('Répondre à l’invitation', route('invites.show', $this->registration->invite_token))
            ->line("À bientôt !");
    }
}