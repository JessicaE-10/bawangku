<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Resources\Products\ProductResource;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Schema as DatabaseSchema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Produk')
                ->icon('heroicon-o-cube')
                ->schema([

                    ImageEntry::make('photo')
                        ->label('Foto Produk')
                        ->disk(config('filesystems.product_disk', 'public'))
                        ->visibility('public')
                        ->imageHeight(220)
                        ->placeholder('Belum ada foto')
                        ->columnSpanFull(),

                    TextEntry::make('name')
                        ->label('Nama Produk')
                        ->weight('bold')
                        ->color('primary'),

                    TextEntry::make('category.name')
                        ->label('Kategori')
                        ->badge()
                        ->color('gray'),

                    ...(DatabaseSchema::hasColumn(
                        'products', 'weight_grams'
                    ) ? [
                        TextEntry::make('weight_grams')
                            ->label('Berat Bersih')
                            ->suffix(' gram')
                            ->placeholder('Belum diisi'),
                    ] : []),

                    TextEntry::make('description')
                        ->label('Deskripsi')
                        ->placeholder('Belum ada deskripsi')
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Harga dan Ketersediaan')
                ->icon('heroicon-o-banknotes')
                ->schema([

                    TextEntry::make('price')
                        ->label('Harga Jual')
                        ->money('IDR', locale: 'id')
                        ->weight('bold')
                        ->color('primary'),

                    TextEntry::make('stock')
                        ->label('Stok Tersedia')
                        ->badge()
                        ->suffix(' pcs')
                        ->color(
                            fn ($state): string =>
                                ProductResource::stockColor((int) $state)
                        ),

                    TextEntry::make('status')
                        ->label('Status Produk')
                        ->badge()
                        ->formatStateUsing(
                            fn ($state) =>
                                ProductResource::STATUSES[$state] ?? $state
                        )
                        ->color(
                            fn ($state): string =>
                                ProductResource::statusColor($state)
                        ),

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