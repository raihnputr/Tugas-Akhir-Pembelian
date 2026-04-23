<?php

namespace App\Filament\Resources\KamarResource\Pages;

use App\Filament\Resources\KamarResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;

class CreateKamar extends CreateRecord
{
    protected static string $resource = KamarResource::class;
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('no_kamar')
                    ->label('No Kamar')
            ]);
    }
}