<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VoucherResource\Pages;
use App\Models\Voucher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VoucherResource extends Resource
{
    protected static ?string $model = Voucher::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Voucher';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->label('Kode Voucher')
                ->required()
                ->unique(ignoreRecord: true)
                ->dehydrateStateUsing(fn (string $state) => strtoupper(trim($state))),
            Forms\Components\Select::make('type')
                ->label('Tipe')
                ->options(['fixed' => 'Nominal (Rp)', 'percent' => 'Persen (%)'])
                ->required(),
            Forms\Components\TextInput::make('value')->label('Nilai Diskon')->numeric()->required(),
            Forms\Components\TextInput::make('min_spend')->label('Min. Belanja (Rp)')->numeric()->default(0),
            Forms\Components\TextInput::make('quota')->label('Kuota')->numeric(),
            Forms\Components\TextInput::make('used_count')->label('Terpakai')->numeric()->default(0),
            Forms\Components\DateTimePicker::make('expires_at')->label('Berlaku Sampai'),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Kode')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('type')->label('Tipe'),
                Tables\Columns\TextColumn::make('value')
                    ->label('Nilai')
                    ->formatStateUsing(fn (Voucher $r) => $r->type === 'percent' ? "{$r->value}%" : 'Rp ' . number_format($r->value, 0, ',', '.')),
                Tables\Columns\TextColumn::make('min_spend')->label('Min. Belanja')->money('IDR'),
                Tables\Columns\TextColumn::make('used_count')
                    ->label('Kuota')
                    ->formatStateUsing(fn (Voucher $r) => $r->quota ? "{$r->used_count} / {$r->quota}" : "{$r->used_count} / ∞"),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVouchers::route('/'),
            'create' => Pages\CreateVoucher::route('/create'),
            'edit' => Pages\EditVoucher::route('/{record}/edit'),
        ];
    }
}
