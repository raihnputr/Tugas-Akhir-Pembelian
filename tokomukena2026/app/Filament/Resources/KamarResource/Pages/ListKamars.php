<?php

namespace App\Filament\Resources\KamarResource\Pages;

use App\Filament\Resources\KamarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKamars extends ListRecords
{
    protected static string $resource = KamarResource::class;

    protected function getHeaderActions(): array
    {
        return $table
        ->columns([
            TextColumn::make('no_kamar')
                ->label('No Kamar'),

            TextColumn::make('nama_kamar')
                ->label('Nama Kamar'),

            TextColumn::make('lantai_kamar')
                ->label('Lantai'),

            ImageColumn::make('foto_kamar')
                ->label('Foto'),

            TextColumn::make('harga_kamar')
                ->label('Harga'),

            TextColumn::make('status_kamar')
                ->label('Status'),
        ])
->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }
}
