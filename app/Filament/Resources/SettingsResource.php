<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingsResource\Pages;
use App\Filament\Resources\SettingsResource\RelationManagers;
use App\Models\Settings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingsResource extends Resource
{
    protected static ?string $model = Settings::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Configurações';

    protected static ?string $modelLabel = 'Configuração';

    protected static ?string $pluralModelLabel = 'Configurações';

    protected static ?string $navigationGroup = 'Sistema';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informações do Site')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->label('Nome do Site')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('site_logo')
                            ->label('Logo do Site')
                            ->image()
                            ->directory("settings"),
                        Forms\Components\FileUpload::make("cover_image")
                            ->label("Imagem de Capa")
                            ->image()
                            ->directory("settings"),
                        Forms\Components\FileUpload::make("profile_image")
                            ->label("Imagem de Perfil")
                            ->image()
                            ->directory("settings"),

                        Forms\Components\TextInput::make('whatsapp_phone')
                            ->label('Telefone WhatsApp')
                            ->required()
                            ->maxLength(255),

                    ])
                    ->columns(2),
                Forms\Components\Section::make("Configurações do Bot WhatsApp")
                    ->schema([
                        Forms\Components\TextInput::make("twilio_sid")
                            ->label("Twilio SID")
                            ->maxLength(255),
                        Forms\Components\TextInput::make("twilio_auth_token")
                            ->label("Twilio Auth Token")
                            ->maxLength(255),
                        Forms\Components\TextInput::make("twilio_whatsapp_number")
                            ->label("Número WhatsApp Twilio")
                            ->maxLength(255),
                    ])
                    ->columns(1),
                Forms\Components\Section::make("Configurações da IA GLOD API")
                    ->schema([
                        Forms\Components\TextInput::make("glod_api_key")
                            ->label("GLOD API Key")
                            ->maxLength(255),
                        Forms\Components\Textarea::make("glod_api_prompt")
                            ->label("GLOD API Prompt")
                            ->rows(10),
                        Forms\Components\TextInput::make("daily_message_limit")
                            ->label("Limite de Mensagens Diárias por Usuário")
                            ->numeric()
                            ->default(50),
                    ])
                    ->columns(1),
                Forms\Components\Section::make("Controles de Segurança do Bot")
                    ->schema([
                        Forms\Components\TagsInput::make("offensive_words")
                            ->label("Palavras Ofensivas (separadas por vírgula)")
                            ->placeholder("Adicione palavras ofensivas"),
                    ])
                    ->columns(1),
                Forms\Components\Section::make("Mensagens Automáticas")
                    ->schema([
                        Forms\Components\Textarea::make("automatic_messages")
                            ->label("Mensagens Automáticas")
                            ->required()
                            ->rows(5)
                            ->default(json_encode([
                                'pending' => 'Seu pedido #{{order_id}} está pendente.',
                                'accepted' => 'Seu pedido #{{order_id}} foi aceito e está sendo preparado.',
                                'out_for_delivery' => 'Seu pedido #{{order_id}} saiu para entrega!',
                                'delivered' => 'Seu pedido #{{order_id}} foi entregue. Obrigado!',
                                'canceled' => 'Seu pedido #{{order_id}} foi cancelado.'
                            ]))
                    ])->columns(1),
                Forms\Components\Section::make("Mensagens de Fidelidade")
                    ->schema([
                        Forms\Components\Textarea::make("loyalty_messages_fidelidade_message")
                            ->label("Mensagem de Fidelidade")
                            ->rows(5)
                            ->default("Esse é o seu progresso atual no Plano Fidelidade ⬇️\n✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯"),
                        Forms\Components\Textarea::make("loyalty_messages_fidelidade_example")
                            ->label("Exemplo de Progresso de Fidelidade")
                            ->rows(2)
                            ->default("✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯"),
                    ])
                    ->columns(1),
                Forms\Components\Section::make("Cores do Site")
                    ->schema([
                        Forms\Components\ColorPicker::make("site_colors.primary")
                            ->label("Cor Primária")
                            ->default("#EF4444"),
                        Forms\Components\ColorPicker::make("site_colors.secondary")
                            ->label("Cor Secundária")
                            ->default("#F59E0B"),
                        Forms\Components\ColorPicker::make("site_colors.accent")
                            ->label("Cor de Destaque")
                            ->default("#10B981"),
                    ])
                    ->columns(3),
                Forms\Components\Section::make("Configurações de Funcionalidades")
                    ->schema([
                        Forms\Components\Toggle::make("show_opening_hours_warning")
                            ->label("Exibir Aviso de Horário de Funcionamento")
                            ->default(true),
                        Forms\Components\Toggle::make("whatsapp_bot_enabled")
                            ->label("Bot WhatsApp Ativado")
                            ->default(true),
                        Forms\Components\Toggle::make("loyalty_program_enabled")
                            ->label("Programa de Fidelidade Ativado")
                            ->default(true),
                        Forms\Components\Toggle::make("new_order_sound_enabled")
                            ->label("Ativar Som de Novo Pedido")
                            ->default(false),
                        Forms\Components\FileUpload::make("new_order_sound_file")
                            ->label("Arquivo de Som para Novo Pedido")
                            ->acceptedFileTypes(["audio/mpeg", "audio/wav"])
                            ->directory("sounds")
                            ->visible(fn (Forms\Get $get) => $get("new_order_sound_enabled"))
                    ])->columns(3)
            ]);

        return $form;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("site_name")
                    ->label("Nome do Site")
                    ->searchable(),
                Tables\Columns\ImageColumn::make("site_logo")
                    ->label("Logo"),
                Tables\Columns\ImageColumn::make("cover_image")
                    ->label("Perfil"),
                Tables\Columns\TextColumn::make("whatsapp_phone")
                    ->label("WhatsApp"),
                Tables\Columns\TextColumn::make("opening_time")
                    ->label("Abre às")
                    ->time("H:i"),
                Tables\Columns\TextColumn::make("closing_time")
                    ->label("Fecha às")
                    ->time("H:i"),
                Tables\Columns\TextColumn::make("daily_message_limit")
                    ->label("Limite Msg/Dia"),
                Tables\Columns\TextColumn::make("offensive_words")
                    ->label("Palavras Ofensivas")
                    ->badge(),
                Tables\Columns\IconColumn::make('whatsapp_bot_enabled')
                    ->label('Bot WhatsApp')
                    ->boolean(),
                Tables\Columns\IconColumn::make('loyalty_program_enabled')
                    ->label('Fidelidade')
                    ->boolean(),
                Tables\Columns\IconColumn::make('new_order_sound_enabled')
                    ->label('Som Pedido')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSettings::route('/create'),
            'edit' => Pages\EditSettings::route('/{record}/edit'),
        ];
    }
}


