<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DelivererResource\Pages;
use App\Filament\Resources\DelivererResource\RelationManagers;
use App\Models\Deliverer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DelivererResource extends Resource
{
    protected static ?string $model = Deliverer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make("name")
                    ->label("Nome")
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make("phone")
                    ->label("Telefone")
                    ->tel()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name")
                    ->label("Nome")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("phone")
                    ->label("Telefone")
                    ->searchable(),
                Tables\Columns\TextColumn::make("created_at")
                    ->label("Criado em")
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make("updated_at")
                    ->label("Atualizado em")
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListDeliverers::route('/'),
            'create' => Pages\CreateDeliverer::route('/create'),
            'edit' => Pages\EditDeliverer::route('/{record}/edit'),
        ];
    }
}
