<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\Registrations\RegistrationResource;
use App\Models\Registration;
use App\Notifications\EventInvitationNotification;
use Filament\Resources\Pages\CreateRecord;

class CreateRegistration extends CreateRecord
{
    protected static string $resource = RegistrationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = Registration::STATUS_INVITED;
        $data['is_attending'] = false;
        $data['registered_at'] = null;

        return $data;
    }

    protected function afterCreate(): void
    {
        $registration = $this->record->loadMissing('event');

        if (!empty($registration->guest_email)) {
            $registration->notify(new EventInvitationNotification($registration));
            $registration->forceFill(['email_sent_at' => now()])->save();
        }
    }
}