<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Models\Product;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('Produto')
                    ->options(Product::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('quantity')
                    ->label('Quantidade')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('price')
                    ->label('Preço')
                    ->required()
                    ->numeric()
                    ->prefix('R$'),
                Forms\Components\Textarea::make('observations')
                    ->label('Observações')
                    ->rows(2),
                Forms\Components\KeyValue::make('selected_flavors')
                    ->label('Sabores Selecionados'),
                Forms\Components\KeyValue::make('selected_addons')
                    ->label('Adicionais Selecionados'),
                Forms\Components\KeyValue::make('selected_complements')
                    ->label('Complementos Selecionados'),
                Forms\Components\KeyValue::make("selected_drinks")
                    ->label("Bebidas Selecionadas"),
                Forms\Components\KeyValue::make("selected_halves")
                    ->label("Metades Selecionadas"),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.name')
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produto')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qtd')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Preço Unit.')
                    ->money('BRL')
                    ->alignRight(),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->money('BRL')
                    ->alignRight()
                    ->getStateUsing(fn ($record) => $record->price * $record->quantity),
                Tables\Columns\TextColumn::make('details')
                    ->label('Detalhes do Pedido')
                    ->html()
                    ->formatStateUsing(function ($state, $record) {
                        $details = [];
                        
                        // Sabores
                        if (!empty($record->selected_flavors)) {
                            $flavors = \App\Models\ProductVariant::whereIn('id', $record->selected_flavors)
                                ->get()
                                ->map(function ($flavor) {
                                    return $flavor->is_premium ? $flavor->name . ' ⭐' : $flavor->name;
                                })
                                ->implode(', ');
                            $details[] = '<strong>Sabores:</strong> ' . $flavors;
                        }
                        
                        // Metades
                        if (!empty($record->selected_halves)) {
                            $halves = [];
                            foreach ($record->selected_halves as $half) {
                                $flavor = \App\Models\ProductVariant::find($half['flavor_id']);
                                if ($flavor) {
                                    $flavorName = $flavor->is_premium ? $flavor->name . ' ⭐' : $flavor->name;
                                    $halves[] = 'Metade ' . $half['half'] . ': ' . $flavorName;
                                }
                            }
                            $details[] = '<strong>Metades:</strong> ' . implode(', ', $halves);
                        }
                        
                        // Adicionais
                        if (!empty($record->selected_addons)) {
                            $addons = \App\Models\ProductVariant::whereIn('id', $record->selected_addons)
                                ->get()
                                ->map(function ($addon) {
                                    return $addon->is_premium ? $addon->name . ' ⭐' : $addon->name;
                                })
                                ->implode(', ');
                            $details[] = '<strong>Adicionais:</strong> ' . $addons;
                        }
                        
                        // Complementos
                        if (!empty($record->selected_complements)) {
                            $complements = \App\Models\ProductVariant::whereIn('id', $record->selected_complements)
                                ->get()
                                ->map(function ($complement) {
                                    return $complement->is_premium ? $complement->name . ' ⭐' : $complement->name;
                                })
                                ->implode(', ');
                            $details[] = '<strong>Complementos:</strong> ' . $complements;
                        }
                        
                        // Bebidas
                        if (!empty($record->selected_drinks)) {
                            $drinks = \App\Models\ProductVariant::whereIn('id', $record->selected_drinks)
                                ->get()
                                ->map(function ($drink) {
                                    return $drink->is_premium ? $drink->name . ' ⭐' : $drink->name;
                                })
                                ->implode(', ');
                            $details[] = '<strong>Bebidas:</strong> ' . $drinks;
                        }
                        
                        // Observações
                        if (!empty($record->observations)) {
                            $details[] = '<strong>Observações:</strong> ' . $record->observations;
                        }
                        
                        return empty($details) ? 'Sem personalizações' : implode('<br>', $details);
                    })
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
