<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Models\VariationOption;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Produk';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Produk')->columns(2)->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Forms\Components\Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required(),
                Forms\Components\Select::make('unit')
                    ->label('Satuan Jual')
                    ->options(['lembar' => 'lembar', 'box' => 'box', 'pcs' => 'pcs'])
                    ->required()
                    ->default('lembar'),
                Forms\Components\TextInput::make('lead_time_days')->label('Estimasi Pengerjaan (hari)')->numeric()->default(1),
                Forms\Components\TextInput::make('sold_count')->label('Terjual')->numeric()->default(0),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\FileUpload::make('images')
                    ->label('Foto Produk')
                    ->disk('public')
                    ->directory('products')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')->label('Rincian Produk')->rows(3)->columnSpanFull(),
                Forms\Components\Textarea::make('specs')->label('Spesifikasi')->rows(3)->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Aturan Pesanan & Finishing')->columns(4)->schema([
                Forms\Components\TextInput::make('min_order')->label('Min. Order')->numeric()->default(1)->required(),
                Forms\Components\TextInput::make('multiple')->label('Kelipatan')->numeric()->default(1)->required(),
                Forms\Components\TextInput::make('finishing_price')->label('Biaya Finishing (Rp)')->numeric()->default(0)->required(),
                Forms\Components\Select::make('finishing_unit')
                    ->label('Satuan Finishing')
                    ->options(['per_order' => 'per order', 'per_unit' => 'per unit'])
                    ->default('per_order'),
            ]),

            Forms\Components\Section::make('Variasi Produk')
                ->description('Maksimal 2 sumbu variasi. Tambah opsi per sumbu, lalu simpan untuk membuat tabel kombinasi otomatis.')
                ->schema([
                    Forms\Components\Repeater::make('variationAxes')
                        ->relationship()
                        ->label('Sumbu Variasi')
                        ->maxItems(2)
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['name'] ?? 'Sumbu baru')
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Sumbu (mis. Desain / Ukuran / Variasi)')
                                ->required()
                                ->maxLength(40),
                            Forms\Components\Repeater::make('options')
                                ->relationship()
                                ->label('Opsi')
                                ->columns(2)
                                ->collapsible()
                                ->itemLabel(fn (array $state) => $state['name'] ?? 'Opsi baru')
                                ->schema([
                                    Forms\Components\TextInput::make('name')->label('Nama Opsi')->required(),
                                    Forms\Components\FileUpload::make('image_path')
                                        ->label('Gambar (opsional)')
                                        ->image()
                                        ->disk('public')
                                        ->directory('variation-options'),
                                    Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                                    Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                                ]),
                        ]),
                ]),

            Forms\Components\Section::make('Kombinasi & Harga')
                ->description('Baris dibuat otomatis dari kombinasi opsi. Aktifkan/hapus baris yang tidak dijual.')
                ->schema([
                    Forms\Components\Actions::make([
                        Forms\Components\Actions\Action::make('aturSemua')
                            ->label('Atur Semua')
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->color('gray')
                            ->form([
                                Forms\Components\TextInput::make('price')->label('Harga Normal (Rp)')->numeric(),
                                Forms\Components\TextInput::make('stock')->label('Stok')->numeric(),
                                Forms\Components\TextInput::make('weight_gram')->label('Berat/unit (g)')->numeric(),
                            ])
                            ->action(function (array $data, Get $get, Set $set) {
                                $rows = $get('variants') ?? [];
                                foreach ($rows as $key => $row) {
                                    if (filled($data['price'] ?? null)) {
                                        $rows[$key]['price'] = $data['price'];
                                    }
                                    if (filled($data['stock'] ?? null)) {
                                        $rows[$key]['stock'] = $data['stock'];
                                    }
                                    if (filled($data['weight_gram'] ?? null)) {
                                        $rows[$key]['weight_gram'] = $data['weight_gram'];
                                    }
                                }
                                $set('variants', $rows);
                                Notification::make()->success()->title('Nilai diterapkan ke semua kombinasi.')->send();
                            }),
                    ])->columnSpanFull(),

                    Forms\Components\Repeater::make('variants')
                        ->relationship()
                        ->label('Kombinasi')
                        ->columns(3)
                        ->collapsible()
                        ->itemLabel(fn (array $state) => self::combinationLabel($state))
                        ->schema([
                            Forms\Components\Hidden::make('option_1_id'),
                            Forms\Components\Hidden::make('option_2_id'),
                            Forms\Components\TextInput::make('price')
                                ->label('Harga Normal (Rp)')
                                ->numeric()
                                ->minValue(0)
                                ->required(fn (Get $get) => (bool) $get('is_active')),
                            Forms\Components\TextInput::make('stock')
                                ->label('Stok')
                                ->numeric()
                                ->minValue(0)
                                ->required(fn (Get $get) => (bool) $get('is_active')),
                            Forms\Components\TextInput::make('weight_gram')->label('Berat /unit (g)')->numeric()->default(10),
                            Forms\Components\TextInput::make('sku')->label('SKU (opsional)'),
                            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                            Forms\Components\Repeater::make('priceTiers')
                                ->relationship()
                                ->label('Harga Grosir')
                                ->columnSpanFull()
                                ->columns(3)
                                ->schema([
                                    Forms\Components\TextInput::make('min_qty')->label('Min Qty')->numeric()->required(),
                                    Forms\Components\TextInput::make('max_qty')->label('Maks Qty (kosong = tak terbatas)')->numeric(),
                                    Forms\Components\TextInput::make('unit_price')->label('Harga /satuan (Rp)')->numeric()->required(),
                                ]),
                        ]),
                ]),
        ]);
    }

    private static function combinationLabel(array $state): string
    {
        $ids = array_filter([$state['option_1_id'] ?? null, $state['option_2_id'] ?? null]);
        $names = $ids ? VariationOption::whereIn('id', $ids)->pluck('name', 'id') : collect();

        return collect($ids)->map(fn ($id) => $names[$id] ?? '?')->implode(' · ') ?: 'Kombinasi';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Produk')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori')->sortable(),
                Tables\Columns\TextColumn::make('unit')->label('Satuan'),
                Tables\Columns\TextColumn::make('variants_count')->counts('variants')->label('Kombinasi'),
                Tables\Columns\TextColumn::make('sold_count')->label('Terjual')->numeric()->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
