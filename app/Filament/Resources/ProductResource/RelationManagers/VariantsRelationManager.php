<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->label('Tipo')
                    ->options([
                        'flavor' => 'Sabor',
                        'addon' => 'Adicional',
                        'complement' => 'Complemento',
                        'drink' => 'Bebida',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('additional_price')
                    ->label('Preço Adicional')
                    ->numeric()
                    ->default(0.00)
                    ->prefix('R$'),
                Forms\Components\Toggle::make('active')
                    ->label('Ativo')
                    ->default(true),
                Forms\Components\Toggle::make('is_premium')
                    ->label('Premium')
                    ->default(false)
                    ->helperText('Itens premium serão exibidos com uma estrela'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'flavor' => 'success',
                        'addon' => 'warning',
                        'complement' => 'info',
                        'drink' => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'flavor' => 'Sabor',
                        'addon' => 'Adicional',
                        'complement' => 'Complemento',
                        'drink' => 'Bebida',
                    }),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->formatStateUsing(function ($state, $record) {
                        return $record->is_premium ? $state . ' ⭐' : $state;
                    }),
                Tables\Columns\TextColumn::make('additional_price')
                    ->label('Preço Adicional')
                    ->money('BRL'),
                Tables\Columns\IconColumn::make('active')
                    ->label('Ativo')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_premium')
                    ->label('Premium')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'flavor' => 'Sabor',
                        'addon' => 'Adicional',
                        'complement' => 'Complemento',
                        'drink' => 'Bebida',
                    ]),
                Tables\Filters\TernaryFilter::make('active')
                    ->label('Ativo'),
                Tables\Filters\TernaryFilter::make('is_premium')
                    ->label('Premium'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
