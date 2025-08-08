<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoyaltyPointsResource\Pages;
use App\Filament\Resources\LoyaltyPointsResource\RelationManagers;
use App\Models\LoyaltyPoints;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Models\User;

class LoyaltyPointsResource extends Resource
{
    protected static ?string $model = LoyaltyPoints::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationLabel = 'Programa de Fidelidade';

    protected static ?string $modelLabel = 'Ponto de Fidelidade';

    protected static ?string $pluralModelLabel = 'Pontos de Fidelidade';

    protected static ?string $navigationGroup = 'Sistema';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Cliente')
                    ->options(User::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('points')
                    ->label('Pontos')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(10),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Cliente')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('points')
                    ->label('Pontos')
                    ->sortable(),
                Tables\Columns\TextColumn::make('progress_bar')
                    ->label('Progresso')
                    ->html(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('completed')
                    ->label('Fidelidade Completa')
                    ->query(fn (Builder $query): Builder => $query->where('points', '>=', 10)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('add_point')
                    ->label('Adicionar Ponto')
                    ->icon('heroicon-o-plus')
                    ->color('success')
                    ->action(function (LoyaltyPoints $record) {
                        if ($record->points < 10) {
                            $record->increment('points');
                        }
                    })
                    ->visible(fn (LoyaltyPoints $record) => $record->points < 10),
                Tables\Actions\Action::make('reset_points')
                    ->label('Resetar Pontos')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(fn (LoyaltyPoints $record) => $record->update(['points' => 0]))
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('points', 'desc');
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
            'index' => Pages\ListLoyaltyPoints::route('/'),
            'create' => Pages\CreateLoyaltyPoints::route('/create'),
            'edit' => Pages\EditLoyaltyPoints::route('/{record}/edit'),
        ];
    }
}
