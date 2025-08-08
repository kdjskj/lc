<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\Settings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Http;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Pedidos';

    protected static ?string $modelLabel = 'Pedido';

    protected static ?string $pluralModelLabel = 'Pedidos';

    protected static ?string $navigationGroup = 'Vendas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Dados do Cliente')
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label('Nome do Cliente')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('customer_whatsapp')
                            ->label('WhatsApp')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('customer_address')
                            ->label('Endereço')
                            ->required()
                            ->rows(2),
                        Forms\Components\TextInput::make('customer_address_reference')
                            ->label('Ponto de Referência')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Dados do Pedido')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pendente',
                                'accepted' => 'Aceito',
                                'out_for_delivery' => 'Saiu para Entrega',
                                'delivered' => 'Entregue',
                                'canceled' => 'Cancelado',
                            ])
                            ->required()
                            ->afterStateUpdated(function ($state, $record) {
                                if ($record) {
                                    self::sendWhatsAppStatusMessage($record, $state);
                                }
                            })
                            ->reactive(),
                        Forms\Components\TextInput::make('payment_method')
                            ->label('Forma de Pagamento')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('change_due')
                            ->label('Troco para')
                            ->numeric()
                            ->prefix('R$'),
                        Forms\Components\TextInput::make("total_price")
                            ->label("Valor Total")
                            ->required()
                            ->numeric()
                            ->prefix("R$"),
                        Forms\Components\Select::make("deliverer_id")
                            ->label("Entregador")
                            ->relationship("deliverer", "name")
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make("neighborhood_id")
                            ->label("Bairro")
                            ->relationship("neighborhood", "name")
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\TextInput::make("delivery_fee")
                            ->label("Taxa de Entrega")
                            ->numeric()
                            ->prefix("R$")
                            ->default(0.00),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Cliente')
                    ->searchable(),
                Tables\Columns\TextColumn::make("customer_whatsapp")
                    ->label("WhatsApp")
                    ->searchable()
                    ->url(fn ($record) => "https://wa.me/" . preg_replace("/[^0-9]/", "", $record->customer_whatsapp))
                    ->openUrlInNewTab()
                    ->icon("heroicon-o-phone"),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->money('BRL')
                    ->sortable()
                    ->formatStateUsing(function ($state, $record) {
                        $itemsTotal = $record->items->sum(function ($item) {
                            return $item->price * $item->quantity;
                        });
                        $deliveryFee = $record->delivery_fee ?? 0;
                        return 'Itens: R$ ' . number_format($itemsTotal, 2, ',', '.') . 
                               ($deliveryFee > 0 ? ' + Entrega: R$ ' . number_format($deliveryFee, 2, ',', '.') : '') .
                               ' = R$ ' . number_format($state, 2, ',', '.');
                    }),
                Tables\Columns\TextColumn::make("order_details")
                    ->label("Detalhes do Pedido")
                    ->html()
                    ->formatStateUsing(function ($state, $record) {
                        $details = [];
                        foreach ($record->items as $item) {
                            $itemDetails = [];
                            $itemDetails[] = "<strong>" . $item->product->name . "</strong> (Qtd: " . $item->quantity . ", Preço Unit.: R$ " . number_format($item->price, 2, ",", ".") . ")";

                            if (!empty($item->observations)) {
                                $itemDetails[] = "Observações: " . $item->observations;
                            }

                            if (!empty($item->selected_flavors)) {
                                $flavors = \App\Models\ProductVariant::whereIn("id", $item->selected_flavors)
                                    ->get()
                                    ->map(function ($flavor) {
                                        return $flavor->is_premium ? $flavor->name . " ⭐" : $flavor->name;
                                    })
                                    ->implode(", ");
                                $itemDetails[] = "Sabores: " . $flavors;
                            }

                            if (!empty($item->selected_halves)) {
                                $halves = [];
                                foreach ($item->selected_halves as $half) {
                                    $flavor = \App\Models\ProductVariant::find($half["flavor_id"]);
                                    if ($flavor) {
                                        $flavorName = $flavor->is_premium ? $flavor->name . " ⭐" : $flavor->name;
                                        $halves[] = "Metade " . $half["half"] . ": " . $flavorName;
                                    }
                                }
                                $itemDetails[] = "Metades: " . implode(", ", $halves);
                            }

                            if (!empty($item->selected_addons)) {
                                $addons = \App\Models\ProductVariant::whereIn("id", $item->selected_addons)
                                    ->get()
                                    ->map(function ($addon) {
                                        return $addon->is_premium ? $addon->name . " ⭐" : $addon->name;
                                    })
                                    ->implode(", ");
                                $itemDetails[] = "Adicionais: " . $addons;
                            }

                            if (!empty($item->selected_complements)) {
                                $complements = \App\Models\ProductVariant::whereIn("id", $item->selected_complements)
                                    ->get()
                                    ->map(function ($complement) {
                                        return $complement->is_premium ? $complement->name . " ⭐" : $complement->name;
                                    })
                                    ->implode(", ");
                                $itemDetails[] = "Complementos: " . $complements;
                            }

                            if (!empty($item->selected_drinks)) {
                                $drinks = \App\Models\ProductVariant::whereIn("id", $item->selected_drinks)
                                    ->get()
                                    ->map(function ($drink) {
                                        return $drink->is_premium ? $drink->name . " ⭐" : $drink->name;
                                    })
                                    ->implode(", ");
                                $itemDetails[] = "Bebidas: " . $drinks;
                            }
                            $details[] = implode("<br>", $itemDetails);
                        }
                        return empty($details) ? "Sem itens" : implode("<hr>", $details);
                    })
                    ->wrap(),
                Tables\Columns\TextColumn::make("deliverer.name")
                    ->label("Entregador")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("neighborhood.name")
                    ->label("Bairro")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("delivery_fee")
                    ->label("Taxa de Entrega")
                    ->money("BRL")
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'accepted' => 'info',
                        'out_for_delivery' => 'primary',
                        'delivered' => 'success',
                        'canceled' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pendente',
                        'accepted' => 'Aceito',
                        'out_for_delivery' => 'Saiu para Entrega',
                        'delivered' => 'Entregue',
                        'canceled' => 'Cancelado',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pendente',
                        'accepted' => 'Aceito',
                        'out_for_delivery' => 'Saiu para Entrega',
                        'delivered' => 'Entregue',
                        'canceled' => 'Cancelado',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('accept')
                    ->label('Aceitar')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn (Order $record) => $record->update(['status' => 'accepted']))
                    ->after(fn (Order $record) => self::sendWhatsAppStatusMessage($record, 'accepted'))
                    ->visible(fn (Order $record) => $record->status === 'pending'),
                Tables\Actions\Action::make('out_for_delivery')
                    ->label('Saiu para Entrega')
                    ->icon('heroicon-o-truck')
                    ->color('primary')
                    ->action(fn (Order $record) => $record->update(['status' => 'out_for_delivery']))
                    ->after(fn (Order $record) => self::sendWhatsAppStatusMessage($record, 'out_for_delivery'))
                    ->visible(fn (Order $record) => $record->status === 'accepted'),
                Tables\Actions\Action::make('delivered')
                    ->label('Entregue')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Order $record) {
                        $record->update(["status" => "delivered"]);
                        // Lógica para adicionar ponto de fidelidade
                        if (Settings::first()->loyalty_program_enabled) {
                            $customer = \App\Models\User::where("whatsapp", $record->customer_whatsapp)->first();
                            if ($customer) {
                                $customer->loyalty_points += 1;
                                $customer->save();
                                self::sendLoyaltyMessage($customer, $record->customer_whatsapp);
                            }
                        }
                    })
                    ->after(fn (Order $record) => self::sendWhatsAppStatusMessage($record, "delivered"))
                    ->visible(fn (Order $record) => $record->status === 'out_for_delivery'),
                Tables\Actions\Action::make('cancel')
                    ->label('Cancelar')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->action(fn (Order $record) => $record->update(['status' => 'canceled']))
                    ->after(fn (Order $record) => self::sendWhatsAppStatusMessage($record, 'canceled'))
                    ->visible(fn (Order $record) => in_array($record->status, ['pending', 'accepted'])),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort("created_at", "desc");
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    protected static function sendWhatsAppStatusMessage(Order $order, string $newStatus): void
    {
        $settings = Settings::first();
        $automaticMessages = json_decode($settings->automatic_messages ?? 
            json_encode([
                'pending' => 'Seu pedido #{{order_id}} está pendente.',
                'accepted' => 'Seu pedido #{{order_id}} foi aceito e está sendo preparado.',
                'out_for_delivery' => 'Seu pedido #{{order_id}} saiu para entrega!',
                'delivered' => 'Seu pedido #{{order_id}} foi entregue. Obrigado!',
                'canceled' => 'Seu pedido #{{order_id}} foi cancelado.'
            ]), true);

        $message = $automaticMessages[$newStatus] ?? null;

        if ($message) {
            $message = str_replace('{{order_id}}', $order->id, $message);
            $message = str_replace('{{customer_name}}', $order->customer_name, $message);
            $message = str_replace('{{new_status}}', $newStatus, $message);

            try {
                Http::post(env('LARAVEL_API_URL') . '/whatsapp/send-message', [
                    'to' => $order->customer_whatsapp,
                    'message' => $message,
                ]);
            } catch (\Exception $e) {
                // Log error or notify admin
                
            }
        }
    }

    protected static function sendLoyaltyMessage($customer, $whatsappNumber): void
    {
        $settings = Settings::first();
        $loyaltyMessages = json_decode($settings->loyalty_messages ?? 
            json_encode([
                'fidelidade_message' => 'Esse é o seu progresso atual no Plano Fidelidade ⬇️\n✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯',
                'fidelidade_example' => '✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯'
            ]), true);

        $message = $loyaltyMessages['fidelidade_message'] ?? 'Esse é o seu progresso atual no Plano Fidelidade ⬇️\n✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯';
        $example = $loyaltyMessages['fidelidade_example'] ?? '✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯';

        $currentPoints = $customer->loyalty_points;
        $progress = '';
        for ($i = 0; $i < 10; $i++) {
            if ($i < $currentPoints) {
                $progress .= '✅';
            } else {
                $progress .= '⭕';
            }
        }
        $message = str_replace('✅⭕⭕⭕⭕⭕⭕⭕⭕⭕ = 🎯', $progress . ' = 🎯', $message);

        try {
            Http::post(env('LARAVEL_API_URL') . '/whatsapp/send-message', [
                'to' => $whatsappNumber,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            // Log error or notify admin
        }
    }
}