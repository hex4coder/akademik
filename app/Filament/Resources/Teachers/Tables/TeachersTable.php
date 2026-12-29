<?php

namespace App\Filament\Resources\Teachers\Tables;

use App\Filament\Actions\DeleteTeacherAction;
use App\Filament\Actions\DeleteTeacherBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeachersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama guru')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Akun login')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                DeleteTeacherAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteTeacherBulkAction::make(),
                ]),
            ]);
    }
}
