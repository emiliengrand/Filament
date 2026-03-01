<?php

namespace App\Filament\Resources\Registrations\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class RegistrationsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event.title')
                    ->label('Événement')
                    ->sortable()
                    ->searchable(),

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

                Tables\Columns\TextColumn::make('registered_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ]);
    }
}