<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kategori')
                ->description('Kelompokkan produk berdasarkan ukuran kemasan.')
                ->icon('heroicon-o-tag')
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Kategori')
                        ->placeholder('Contoh: Kemasan Kecil')
                        ->prefixIcon('heroicon-o-tag')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ])
                ->columnSpanFull(),
        ]);
    }
}