<?php

namespace App\Filament\Resources\Potensis\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class PotensiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                Select::make('kategori')
                    ->options([
                        'UMKM' => 'UMKM',
                        'Wisata' => 'Wisata',
                    ])
                    ->required(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('potensi')
                    ->nullable()
                    ->columnSpanFull(),
                TextInput::make('alamat')->nullable(),
                TextInput::make('kontak')->nullable(),
            ]);
    }
}