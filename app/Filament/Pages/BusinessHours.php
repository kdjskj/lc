<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Models\Settings;

class BusinessHours extends Page implements HasForms
{
    use InteractsWithForms;
    
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Horários de Funcionamento';
    protected static ?string $title = 'Horários de Funcionamento';
    protected static ?string $navigationGroup = 'Configurações';
    protected static string $view = 'filament.pages.business-hours';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->loadSettings());
    }

    private function loadSettings(): array
    {
        $settings = Settings::first();
        $businessHours = [];
        
        if ($settings && !empty($settings->business_hours)) {
            try {
                $decoded = json_decode($settings->business_hours, true);
                if (is_array($decoded)) {
                    $businessHours = $decoded;
                }
            } catch (\Exception $e) {
                \Log::error('Erro ao carregar horários: ' . $e->getMessage());
            }
        }

        return [
            'timezone' => $settings->timezone ?? 'America/Sao_Paulo',

            'monday_enabled' => $businessHours['monday']['enabled'] ?? true,
            'monday_open' => is_string($businessHours['monday']['open'] ?? null) ? $businessHours['monday']['open'] : '08:00',
            'monday_close' => is_string($businessHours['monday']['close'] ?? null) ? $businessHours['monday']['close'] : '22:00',

            'tuesday_enabled' => $businessHours['tuesday']['enabled'] ?? true,
            'tuesday_open' => is_string($businessHours['tuesday']['open'] ?? null) ? $businessHours['tuesday']['open'] : '08:00',
            'tuesday_close' => is_string($businessHours['tuesday']['close'] ?? null) ? $businessHours['tuesday']['close'] : '22:00',

            'wednesday_enabled' => $businessHours['wednesday']['enabled'] ?? true,
            'wednesday_open' => is_string($businessHours['wednesday']['open'] ?? null) ? $businessHours['wednesday']['open'] : '08:00',
            'wednesday_close' => is_string($businessHours['wednesday']['close'] ?? null) ? $businessHours['wednesday']['close'] : '22:00',

            'thursday_enabled' => $businessHours['thursday']['enabled'] ?? true,
            'thursday_open' => is_string($businessHours['thursday']['open'] ?? null) ? $businessHours['thursday']['open'] : '08:00',
            'thursday_close' => is_string($businessHours['thursday']['close'] ?? null) ? $businessHours['thursday']['close'] : '22:00',

            'friday_enabled' => $businessHours['friday']['enabled'] ?? true,
            'friday_open' => is_string($businessHours['friday']['open'] ?? null) ? $businessHours['friday']['open'] : '08:00',
            'friday_close' => is_string($businessHours['friday']['close'] ?? null) ? $businessHours['friday']['close'] : '22:00',

            'saturday_enabled' => $businessHours['saturday']['enabled'] ?? true,
            'saturday_open' => is_string($businessHours['saturday']['open'] ?? null) ? $businessHours['saturday']['open'] : '08:00',
            'saturday_close' => is_string($businessHours['saturday']['close'] ?? null) ? $businessHours['saturday']['close'] : '22:00',

            'sunday_enabled' => $businessHours['sunday']['enabled'] ?? false,
            'sunday_open' => is_string($businessHours['sunday']['open'] ?? null) ? $businessHours['sunday']['open'] : '08:00',
            'sunday_close' => is_string($businessHours['sunday']['close'] ?? null) ? $businessHours['sunday']['close'] : '22:00',
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Configurações Gerais')
                    ->schema([
                        Forms\Components\Select::make('timezone')
                            ->label('Fuso Horário')
                            ->options([
                                'America/Sao_Paulo' => 'Brasília (GMT-3)',
                                'America/Manaus' => 'Manaus (GMT-4)',
                                'America/Rio_Branco' => 'Rio Branco (GMT-5)',
                                'America/Noronha' => 'Fernando de Noronha (GMT-2)',
                            ])
                            ->required()
                            ->default('America/Sao_Paulo'),
                    ]),

                Forms\Components\Section::make('Horários por Dia da Semana')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('monday_enabled')
                                    ->label('Segunda-feira')
                                    ->default(true),
                                Forms\Components\TimePicker::make('monday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('monday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('tuesday_enabled')
                                    ->label('Terça-feira')
                                    ->default(true),
                                Forms\Components\TimePicker::make('tuesday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('tuesday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('wednesday_enabled')
                                    ->label('Quarta-feira')
                                    ->default(true),
                                Forms\Components\TimePicker::make('wednesday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('wednesday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('thursday_enabled')
                                    ->label('Quinta-feira')
                                    ->default(true),
                                Forms\Components\TimePicker::make('thursday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('thursday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('friday_enabled')
                                    ->label('Sexta-feira')
                                    ->default(true),
                                Forms\Components\TimePicker::make('friday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('friday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('saturday_enabled')
                                    ->label('Sábado')
                                    ->default(true),
                                Forms\Components\TimePicker::make('saturday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('saturday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Toggle::make('sunday_enabled')
                                    ->label('Domingo')
                                    ->default(false),
                                Forms\Components\TimePicker::make('sunday_open')
                                    ->label('Abertura')
                                    ->default('08:00'),
                                Forms\Components\TimePicker::make('sunday_close')
                                    ->label('Fechamento')
                                    ->default('22:00'),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Salvar Configurações')
                ->color('primary')
                ->action('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $businessHours = [
            'monday' => [
                'enabled' => $data['monday_enabled'] ?? false,
                'open' => $data['monday_open'] ?? '08:00',
                'close' => $data['monday_close'] ?? '22:00',
            ],
            'tuesday' => [
                'enabled' => $data['tuesday_enabled'] ?? false,
                'open' => $data['tuesday_open'] ?? '08:00',
                'close' => $data['tuesday_close'] ?? '22:00',
            ],
            'wednesday' => [
                'enabled' => $data['wednesday_enabled'] ?? false,
                'open' => $data['wednesday_open'] ?? '08:00',
                'close' => $data['wednesday_close'] ?? '22:00',
            ],
            'thursday' => [
                'enabled' => $data['thursday_enabled'] ?? false,
                'open' => $data['thursday_open'] ?? '08:00',
                'close' => $data['thursday_close'] ?? '22:00',
            ],
            'friday' => [
                'enabled' => $data['friday_enabled'] ?? false,
                'open' => $data['friday_open'] ?? '08:00',
                'close' => $data['friday_close'] ?? '22:00',
            ],
            'saturday' => [
                'enabled' => $data['saturday_enabled'] ?? false,
                'open' => $data['saturday_open'] ?? '08:00',
                'close' => $data['saturday_close'] ?? '22:00',
            ],
            'sunday' => [
                'enabled' => $data['sunday_enabled'] ?? false,
                'open' => $data['sunday_open'] ?? '08:00',
                'close' => $data['sunday_close'] ?? '22:00',
            ],
        ];

        $settings = Settings::first();
        if (!$settings) {
            $settings = new Settings();
        }

        $settings->business_hours = json_encode($businessHours);
        $settings->timezone = $data['timezone'] ?? 'America/Sao_Paulo';
        $settings->save();

        Notification::make()
            ->title('Configurações salvas com sucesso!')
            ->success()
            ->send();
    }
}
