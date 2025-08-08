<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Categorias';

    protected static ?string $modelLabel = 'Categoria';

    protected static ?string $pluralModelLabel = 'Categorias';

    protected static ?string $navigationGroup = 'Produtos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Toggle::make('status')
                    ->label('Ativo')
                    ->default(true),
                Forms\Components\Section::make('Configurações de Opções')
                    ->schema([
                        Forms\Components\Toggle::make('allow_flavors')
                            ->label('Permitir Sabores')
                            ->default(false),
                        Forms\Components\Toggle::make('allow_addons')
                            ->label('Permitir Adicionais')
                            ->default(false),
                        Forms\Components\Toggle::make('allow_complements')
                            ->label('Permitir Complementos')
                            ->default(false),
                        Forms\Components\Toggle::make('allow_drinks')
                            ->label('Permitir Bebidas')
                            ->default(false),
                        Forms\Components\Toggle::make('allow_observations')
                            ->label('Permitir Observações')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->label('Status')
                    ->boolean(),
                Tables\Columns\IconColumn::make('allow_flavors')
                    ->label('Sabores')
                    ->boolean(),
                Tables\Columns\IconColumn::make('allow_addons')
                    ->label('Adicionais')
                    ->boolean(),
                Tables\Columns\IconColumn::make('allow_complements')
                    ->label('Complementos')
                    ->boolean(),
                Tables\Columns\IconColumn::make('allow_drinks')
                    ->label('Bebidas')
                    ->boolean(),
                Tables\Columns\IconColumn::make('allow_observations')
                    ->label('Observações')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Status'),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
