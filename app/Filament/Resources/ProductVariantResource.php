<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductVariantResource\Pages;
use App\Filament\Resources\ProductVariantResource\RelationManagers;
use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Models\Product;

class ProductVariantResource extends Resource
{
    protected static ?string $model = ProductVariant::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'Variações de Produtos';

    protected static ?string $modelLabel = 'Variação';

    protected static ?string $pluralModelLabel = 'Variações';

    protected static ?string $navigationGroup = 'Produtos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('Produto')
                    ->options(Product::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\Select::make('type')
                    ->label('Tipo')
                    ->options([
                        'flavor' => 'Sabor',
                        'addon' => 'Adicional',
                        'complement' => 'Complemento',
                        'drink' => 'Bebida',
                        'custom_increment' => 'Incremento Personalizado',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('additional_price')
                    ->label('Preço Adicional')
                    ->numeric()
                    ->default(0.00),
                Forms\Components\Toggle::make("active")
                    ->label("Ativo")
                    ->default(true),
                Forms\Components\Toggle::make("is_premium")
                    ->label("É Premium")
                    ->default(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produto')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'flavor' => 'success',
                        'addon' => 'warning',
                        'complement' => 'info',
                        'drink' => 'primary',
                        'custom_increment' => 'gray',
                        
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'flavor' => 'Sabor',
                        'addon' => 'Adicional',
                        'complement' => 'Complemento',
                        'drink' => 'Bebida',
                        'custom_increment' => 'Incremento Personalizado',
                    }),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->searchable(),
                Tables\Columns\TextColumn::make('additional_price')
                    ->label('Preço Adicional')
                    ->money('BRL')
                    ->sortable(),
                Tables\Columns\IconColumn::make("active")
                    ->label("Ativo")
                    ->boolean(),
                Tables\Columns\IconColumn::make("is_premium")
                    ->label("É Premium")
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('product')
                    ->label('Produto')
                    ->relationship('product', 'name'),
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'flavor' => 'Sabor',
                        'addon' => 'Adicional',
                        'complement' => 'Complemento',
                        'drink' => 'Bebida',
                        'custom_increment' => 'Incremento Personalizado',
                    ]),
                Tables\Filters\TernaryFilter::make('active')
                    ->label('Ativo'),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductVariants::route('/'),
            'create' => Pages\CreateProductVariant::route('/create'),
            'edit' => Pages\EditProductVariant::route('/{record}/edit'),
        ];
    }
}
