<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Resources\Products\ProductResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Schema as DatabaseSchema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Produk')
                ->icon('heroicon-o-cube')
                ->schema([

                    TextInput::make('name')
                        ->label('Nama Produk')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Contoh: Bawang Goreng Original'),

                    Select::make('category_id')
                        ->label('Kategori Produk')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    ...(DatabaseSchema::hasColumn(
                        'products', 'weight_grams'
                    ) ? [
                        TextInput::make('weight_grams')
                            ->label('Berat Bersih')
                            ->integer()
                            ->minValue(1)
                            ->maxValue(1000000)
                            ->suffix('gram'),
                    ] : []),

                    Textarea::make('description')
                        ->label('Deskripsi Produk')
                        ->rows(4)
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Harga dan Stok')
                ->icon('heroicon-o-banknotes')
                ->schema([

                    TextInput::make('price')
                        ->label('Harga Jual')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(99999999.99)
                        ->step(0.01)
                        ->prefix('Rp')
                        ->required(),

                    TextInput::make('stock')
                        ->label('Stok')
                        ->integer()
                        ->minValue(0)
                        ->maxValue(1000000)
                        ->default(0)
                        ->required()
                        ->suffix('pcs')
                        ->disabledOn('edit')
                        ->helperText(
                            fn (string $operation): string =>
                                $operation === 'edit'
                                    ? 'Gunakan tombol Ubah Stok pada daftar produk.'
                                    : 'Masukkan jumlah kemasan yang tersedia.'
                        ),

                    Select::make('status')
                        ->label('Status Produk')
                        ->options(ProductResource::STATUSES)
                        ->default('active')
                        ->required()
                        ->helperText(
                            'Produk nonaktif tidak ditampilkan di toko.'
                        ),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Foto Produk')
                ->icon('heroicon-o-photo')
                ->schema([

                    FileUpload::make('photo')
                        ->label('Foto Produk')
                        ->image()
                        ->disk(config('filesystems.product_disk', 'public'))
                        ->directory('products')
                        ->visibility('public')
                        ->imagePreviewHeight('250')
                        ->maxSize(5120)
                        ->columnSpanFull(),

                ])
                ->columnSpanFull(),
        ]);
    }
}