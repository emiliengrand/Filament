<?php

namespace App\Filament\Resources\Registrations\Schemas;

use Filament\Forms;

class RegistrationForm
{
    public static function components(): array
    {
        return [
            Forms\Components\Select::make('event_id')
                ->label('Événement')
                ->relationship('event', 'title')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\TextInput::make('guest_name')
                ->label('Nom')
                ->maxLength(255)
                ->nullable(),

            Forms\Components\TextInput::make('guest_email')
                ->label('Email')
                ->email()
                ->maxLength(255)
                ->nullable(),

            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options([
                    'INVITED' => 'INVITED',
                    'REGISTERED' => 'REGISTERED',
                    'CANCELLED' => 'CANCELLED',
                ])
                ->required(),

            Forms\Components\Toggle::make('is_attending')
                ->label('Présent'),

            Forms\Components\Textarea::make('dietary_info')
                ->label('Contraintes alimentaires')
                ->maxLength(2000)
                ->nullable(),

            Forms\Components\DateTimePicker::make('registered_at')
                ->label('Inscrit le')
                ->nullable(),
        ];
    }
}