<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->icon('heroicon-o-tag')
                    ->iconColor('primary')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('products_count')
                    ->label('Jumlah Produk')
                    ->counts('products')
                    ->badge()
                    ->color(fn ($state): string =>
                        (int) $state > 0 ? 'success' : 'gray')
                    ->formatStateUsing(fn ($state): string =>
                        $state . ' produk')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->color('gray'),

                EditAction::make()
                    ->label('Edit')
                    ->color('primary'),
            ])
            ->defaultSort('id', 'desc')
            ->striped()
            ->paginated([5, 10, 25, 50])
            ->emptyStateHeading('Belum ada kategori produk')
            ->emptyStateDescription(
                'Tambahkan kategori untuk mengelompokkan produk.'
            )
            ->emptyStateIcon('heroicon-o-tag');
    }
}