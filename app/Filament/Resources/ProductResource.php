<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Models\Category;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Produtos';

    protected static ?string $modelLabel = 'Produto';

    protected static ?string $pluralModelLabel = 'Produtos';

    protected static ?string $navigationGroup = 'Produtos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informações Básicas')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nome')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Descrição')
                            ->rows(3),
                        Forms\Components\FileUpload::make('image')
                            ->label('Imagem')
                            ->image()
                            ->directory('products'),
                        Forms\Components\TextInput::make('base_price')
                            ->label('Preço Base')
                            ->required()
                            ->numeric()
                            ->prefix('R$'),
                        Forms\Components\Select::make('category_id')
                            ->label('Categoria')
                            ->options(Category::all()->pluck('name', 'id'))
                            ->required(),
                        Forms\Components\Toggle::make('status')
                            ->label('Ativo')
                            ->default(true),
                        Forms\Components\Toggle::make('promotion')
                            ->label('Em Promoção')
                            ->default(false),
                        Forms\Components\Toggle::make("allow_halves")
                            ->label("Permitir Metades")
                            ->reactive(),
                        Forms\Components\TextInput::make("max_halves")
                            ->label("Número Máximo de Metades")
                            ->numeric()
                            ->requiredWith("allow_halves")
                            ->hidden(fn (Forms\Get $get): bool => !$get("allow_halves")),

                        Forms\Components\Select::make("flavor_selection_type")
                            ->label("Tipo de Seleção de Sabor")
                            ->options([
                                "single" => "Apenas um Sabor",
                                "multiple" => "Múltiplos Sabores",
                                "halves" => "Metades (Pizza)",
                            ])
                            ->reactive()
                            ->required(),
                        Forms\Components\TextInput::make("max_flavors")
                            ->label("Número Máximo de Sabores")
                            ->numeric()
                            ->requiredWith("flavor_selection_type", ["multiple", "halves"])
                            ->hidden(fn (Forms\Get $get): bool => !in_array($get("flavor_selection_type"), ["multiple", "halves"])),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Imagem'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Categoria')
                    ->sortable(),
                Tables\Columns\TextColumn::make('base_price')
                    ->label('Preço Base')
                    ->money('BRL')
                    ->sortable(),
                Tables\Columns\IconColumn::make('status')
                    ->label('Status')
                    ->boolean(),
                Tables\Columns\IconColumn::make('promotion')
                    ->label('Promoção')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Categoria')
                    ->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Status'),
                Tables\Filters\TernaryFilter::make('promotion')
                    ->label('Em Promoção'),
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
            RelationManagers\VariantsRelationManager::class,
        ];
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
