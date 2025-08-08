<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AffiliateResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AffiliateResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Programa de Afiliados';

    protected static ?string $modelLabel = 'Afiliado';

    protected static ?string $pluralModelLabel = 'Afiliados';

    protected static ?string $navigationGroup = 'Vendas';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereNotNull('referral_code')
            ->withCount(['referrals as total_referrals'])
            ->with(['referrals.orders' => function($query) {
                $query->where('status', 'delivered');
            }]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('E-mail')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('whatsapp')
                    ->label('WhatsApp')
                    ->maxLength(255),
                Forms\Components\TextInput::make('referral_code')
                    ->label('Código de Indicação')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('referral_points')
                    ->label('Pontos de Indicação')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('total_referrals')
                    ->label('Total de Indicações')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('loyalty_points')
                    ->label('Pontos de Fidelidade')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('referral_code')
                    ->label('Código de Indicação')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Código copiado!')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_referrals')
                    ->label('Total de Indicações')
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('referral_points')
                    ->label('Pontos Acumulados')
                    ->money('BRL')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_earnings')
                    ->label('Ganhos Totais')
                    ->money('BRL')
                    ->getStateUsing(function (User $record) {
                        return $record->referrals->sum(function($referral) {
                            return $referral->orders->sum('total_price') * 0.05;
                        });
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data de Cadastro')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('has_referrals')
                    ->label('Com Indicações')
                    ->query(fn (Builder $query): Builder => $query->has('referrals')),
                Tables\Filters\Filter::make('high_earners')
                    ->label('Grandes Indicadores')
                    ->query(fn (Builder $query): Builder => $query->where('referral_points', '>', 100)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('referral_points', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAffiliates::route('/'),
            'create' => Pages\CreateAffiliate::route('/create'),
            'view' => Pages\ViewAffiliate::route('/{record}'),
            'edit' => Pages\EditAffiliate::route('/{record}/edit'),
        ];
    }
}

