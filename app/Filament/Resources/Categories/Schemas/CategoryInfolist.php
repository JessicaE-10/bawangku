<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kategori')
                ->icon('heroicon-o-tag')
                ->schema([
                    TextEntry::make('name')
                        ->label('Nama Kategori')
                        ->weight('bold')
                        ->color('primary'),

                    TextEntry::make('products_count')
                        ->label('Jumlah Produk')
                        ->state(fn (Category $record): int =>
                            $record->products()->count())
                        ->badge()
                        ->color(fn ($state): string =>
                            (int) $state > 0 ? 'success' : 'gray'),

                    TextEntry::make('created_at')
                        ->label('Tanggal Dibuat')
                        ->dateTime('d M Y, H:i'),

                    TextEntry::make('updated_at')
                        ->label('Terakhir Diperbarui')
                        ->dateTime('d M Y, H:i'),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}