<?php

namespace App\Filament\Pages;

use App\Models\StoreProfile;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class StoreSettings extends Page
{
    protected static ?string $navigationLabel = 'Profil Usaha';

    protected static ?string $title = 'Profil Usaha';

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-building-storefront';

    protected static ?int $navigationSort = 7;

    protected string $view = 'filament.pages.store-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Arr::only(
            StoreProfile::settings(),
            (new StoreProfile())->getFillable(),
        ));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Usaha')
                    ->description(config(
                        'bawangku.name',
                        'Bawang Goreng Bu Enny'
                    ))
                    ->schema([
                        Textarea::make('description')
                            ->label('Deskripsi usaha')
                            ->required()
                            ->maxLength(2000)
                            ->rows(4)
                            ->columnSpanFull(),

                        TextInput::make('phone')
                            ->label('Nomor WhatsApp')
                            ->placeholder('6281234567890')
                            ->helperText('Gunakan kode negara 62, tanpa spasi.')
                            ->regex('/^\+?62[0-9]{7,16}$/')
                            ->maxLength(25),

                        TextInput::make('hours')
                            ->label('Jam operasional')
                            ->placeholder('Senin–Sabtu, 08.00–17.00 WIB')
                            ->maxLength(255),

                        Textarea::make('address')
                            ->label('Alamat usaha')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Rekening Pembayaran')
                    ->description(
                        'Lengkapi ketiga kolom agar pelanggan dapat melakukan konfirmasi transfer.'
                    )
                    ->schema([
                        TextInput::make('bank')
                            ->label('Nama bank')
                            ->maxLength(255),

                        TextInput::make('account_name')
                            ->label('Nama pemilik rekening')
                            ->maxLength(255),

                        TextInput::make('account_number')
                            ->label('Nomor rekening')
                            ->maxLength(50),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $profile = StoreProfile::find(1) ?? new StoreProfile();

        $profile->id = 1;
        $profile->fill($data);
        $profile->save();

        Notification::make()
            ->title('Profil usaha berhasil disimpan')
            ->success()
            ->send();
    }
}