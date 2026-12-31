<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk(config('filesystems.product_disk', 'public'))
                    ->visibility('public')
                    ->imageSize(64)
                    ->square(),

                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Harga Jual')
                    ->formatStateUsing(
                        fn ($state): string =>
                            'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->weight('bold')
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('stock')
                    ->label('Stok')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string =>
                            (int) $state === 0
                                ? 'Habis'
                                : $state . ' pcs'
                    )
                    ->color(
                        fn ($state): string =>
                            ProductResource::stockColor((int) $state)
                    )
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state) =>
                            ProductResource::STATUSES[$state] ?? $state
                    )
                    ->color(
                        fn ($state): string =>
                            ProductResource::statusColor($state)
                    )
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([

                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('Status Produk')
                    ->options(ProductResource::STATUSES),

                SelectFilter::make('stock_state')
                    ->label('Ketersediaan Stok')
                    ->options([
                        'available' => 'Tersedia (5 atau lebih)',
                        'low' => 'Stok Menipis (1–4)',
                        'empty' => 'Stok Habis',
                    ])
                    ->query(
                        fn (Builder $query, array $data): Builder =>
                            match ($data['value'] ?? null) {
                                'available' => $query
                                    ->where('stock', '>=', 5),

                                'low' => $query
                                    ->whereBetween('stock', [1, 4]),

                                'empty' => $query
                                    ->where('stock', 0),

                                default => $query,
                            }
                    ),

            ])
            ->recordActions([

                ViewAction::make()
                    ->label('Detail')
                    ->color('gray'),

                EditAction::make()
                    ->label('Edit')
                    ->color('primary'),

                self::adjustStockAction(),

            ])
            ->defaultSort('id', 'desc')
            ->striped()
            ->paginated([5, 10, 25, 50])
            ->emptyStateHeading('Belum ada produk')
            ->emptyStateDescription(
                'Tambahkan produk Bawang Goreng Bu Enny.'
            )
            ->emptyStateIcon('heroicon-o-cube');
    }

    public static function adjustStockAction(): Action
    {
        return Action::make('adjustStock')
            ->label('Ubah Stok')
            ->icon('heroicon-o-arrows-up-down')
            ->color('info')
            ->modalHeading('Perbarui Stok Produk')
            ->visible(
                fn (Product $record): bool =>
                    ProductResource::canEdit($record)
            )
            ->schema([

                Select::make('operation')
                    ->label('Jenis Perubahan')
                    ->options([
                        'add' => 'Tambah Stok',
                        'subtract' => 'Kurangi Stok',
                    ])
                    ->required(),

                TextInput::make('quantity')
                    ->label('Jumlah')
                    ->integer()
                    ->minValue(1)
                    ->maxValue(1000000)
                    ->required()
                    ->suffix('pcs'),

            ])
            ->action(function (Product $record, array $data): void {

                abort_unless(
                    ProductResource::canEdit($record), 403
                );

                $quantity = (int) $data['quantity'];

                $query = Product::query()
                    ->whereKey($record->getKey());

                $updated = match ($data['operation']) {

                    'add' => $query
                        ->where('stock', '<=', 1000000 - $quantity)
                        ->increment('stock', $quantity),

                    'subtract' => $query
                        ->where('stock', '>=', $quantity)
                        ->decrement('stock', $quantity),

                    default => 0,
                };

                if (!$updated) {
                    Notification::make()
                        ->title('Stok gagal diperbarui')
                        ->body(
                            'Jumlah melebihi stok tersedia atau batas maksimum.'
                        )
                        ->danger()
                        ->send();

                    return;
                }

                Notification::make()
                    ->title('Stok berhasil diperbarui')
                    ->success()
                    ->send();
            });
    }
}