<?php

namespace App\Filament\Resources\Bukus\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BukuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                TextInput::make('pengarang')
                    ->required(),
                TextInput::make('penerbit')
                    ->required(),
                TextInput::make('tahun_terbit')
                    ->required(),
                TextInput::make('kategori_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
