<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Pesanan';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $count = Order::whereIn('status', ['menunggu_cek_file', 'produksi'])->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Status & Pembayaran')->columns(3)->schema([
                Forms\Components\TextInput::make('order_code')->label('Kode Order')->disabled(),
                Forms\Components\Select::make('status')
                    ->label('Status Produksi')
                    ->options(config('forit.order_statuses'))
                    ->required(),
                Forms\Components\Select::make('payment_status')
                    ->label('Status Bayar')
                    ->options(['unpaid' => 'Belum Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa'])
                    ->required(),
                Forms\Components\Textarea::make('internal_note')->label('Catatan Internal Admin')->rows(2)->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Pelanggan & Pengiriman')->columns(2)->schema([
                Forms\Components\TextInput::make('customer_name')->label('Nama')->disabled(),
                Forms\Components\TextInput::make('customer_phone')->label('WhatsApp')->disabled(),
                Forms\Components\TextInput::make('customer_email')->label('Email')->disabled(),
                Forms\Components\TextInput::make('courier')->label('Kurir')->disabled(),
                Forms\Components\Textarea::make('shipping_address')->label('Alamat')->disabled()->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Item Pesanan & File Cetak')->schema([
                Forms\Components\Repeater::make('items')
                    ->relationship()
                    ->addable(false)
                    ->deletable(false)
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('product_name')->label('Produk')->disabled(),
                        Forms\Components\TextInput::make('variant_snapshot')->label('Varian')->disabled(),
                        Forms\Components\TextInput::make('qty')->label('Jumlah')->disabled(),
                        Forms\Components\Select::make('file_status')
                            ->label('Status File Desain')
                            ->options(['pending' => 'Menunggu Cek', 'ok' => 'OK 300 DPI', 'reupload' => 'Perlu Ganti File']),
                        Forms\Components\Placeholder::make('file_link')
                            ->label('File Desain')
                            ->columnSpanFull()
                            ->content(function (?OrderItem $record): HtmlString {
                                if (! $record || ! $record->design_file_name) {
                                    return new HtmlString('<span class="text-gray-500">Belum ada file diunggah</span>');
                                }
                                $name = e($record->design_file_name);
                                $url = $record->fileUrl();

                                return $url
                                    ? new HtmlString("<a href=\"{$url}\" target=\"_blank\" class=\"text-primary-600 underline font-semibold\">Unduh / Lihat: {$name}</a>")
                                    : new HtmlString("<span class=\"font-medium\">{$name} (sampel)</span>");
                            }),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_code')->label('Kode')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('customer_name')->label('Pelanggan')->searchable(),
                Tables\Columns\TextColumn::make('customer_phone')->label('WhatsApp'),
                Tables\Columns\TextColumn::make('total')->label('Total')->money('IDR')->sortable(),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Bayar')
                    ->badge()
                    ->color(fn (string $state) => $state === 'paid' ? 'success' : 'warning'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => config("forit.order_statuses.{$state}", $state))
                    ->color(fn (string $state) => match ($state) {
                        'selesai', 'dikirim' => 'success',
                        'produksi' => 'info',
                        'dibatalkan' => 'danger',
                        default => 'warning',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(config('forit.order_statuses')),
            ])
            ->actions([
                Tables\Actions\Action::make('whatsapp')
                    ->label('Chat WA')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (Order $r) => $r->whatsappUrl(), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
