<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\Registrations\RegistrationResource;
use App\Models\Registration;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;

class ListRegistrations extends ListRecords
{
    protected static string $resource = RegistrationResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->whereNull('parent_registration_id'))

            ->columns([
                Tables\Columns\TextColumn::make('event.title')
                    ->label('Événement')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('guest_name')
                    ->label('Nom')
                    ->searchable(),

                Tables\Columns\TextColumn::make('guest_email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_attending')
                    ->label('Présent')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('participants')
                    ->label('Participants')
                    ->state(fn (Registration $record) => 1 + $record->children()->count()),

                Tables\Columns\TextColumn::make('registered_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])

            ->headerActions([
                Actions\CreateAction::make(),

                Action::make('exportCsv')
                    ->label('Exporter CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(route('admin.registrations.export'))
                    ->openUrlInNewTab(),
            ]);
    }
}