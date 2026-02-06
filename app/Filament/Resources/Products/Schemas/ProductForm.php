<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Dropdown kategori
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->required(),

                // Input lainnya
                TextInput::make('kodebarang')
                    ->label('Kode Barang')
                    ->required(),

                TextInput::make('namabarang')
                    ->label('Nama Barang')
                    ->required(),

                TextInput::make('harga')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
