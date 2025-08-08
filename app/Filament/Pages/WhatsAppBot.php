<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Models\Settings;
use Illuminate\Support\Facades\Process;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class WhatsAppBot extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static string $view = 'filament.pages.whatsapp-bot';
    protected static ?string $navigationLabel = 'Bot WhatsApp';
    protected static ?string $title = 'Gerenciamento do Bot WhatsApp';
    protected static ?string $navigationGroup = 'Configurações';

    public ?array $data = [];
    public bool $botRunning = false;
    public ?string $qrCode = null;
    public ?string $botStatus = 'disconnected';

    public function mount(): void
    {
        $settings = Settings::first();
        
        $this->data = [
            'twilio_sid' => $settings->twilio_sid ?? '',
            'twilio_auth_token' => $settings->twilio_auth_token ?? '',
            'twilio_whatsapp_number' => $settings->twilio_whatsapp_number ?? '',
            'whatsapp_bot_enabled' => $settings->whatsapp_bot_enabled ?? false,
        ];

        $this->form->fill($this->data);
        $this->checkBotStatus();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Configurações do Twilio')
                    ->description('Configure as credenciais do Twilio para integração com WhatsApp')
                    ->schema([
                        Forms\Components\TextInput::make('twilio_sid')
                            ->label('Twilio SID')
                            ->required()
                            ->password()
                            ->revealable(),
                        Forms\Components\TextInput::make('twilio_auth_token')
                            ->label('Twilio Auth Token')
                            ->required()
                            ->password()
                            ->revealable(),
                        Forms\Components\TextInput::make('twilio_whatsapp_number')
                            ->label('Número WhatsApp Twilio')
                            ->helperText('Formato: whatsapp:+14155238886')
                            ->required(),
                        Forms\Components\Toggle::make('whatsapp_bot_enabled')
                            ->label('Bot WhatsApp Habilitado')
                            ->helperText('Ativar/desativar o bot do WhatsApp'),
                    ]),

                Forms\Components\Section::make('Status do Bot')
                    ->description('Informações sobre o status atual do bot')
                    ->schema([
                        Forms\Components\Placeholder::make('bot_status')
                            ->label('Status')
                            ->content(fn (): string => match($this->botStatus) {
                                'connected' => '🟢 Conectado',
                                'connecting' => '🟡 Conectando...',
                                'disconnected' => '🔴 Desconectado',
                                'error' => '❌ Erro',
                                default => '❓ Desconhecido'
                            }),
                        Forms\Components\Placeholder::make('bot_running')
                            ->label('Processo')
                            ->content(fn (): string => $this->botRunning ? '✅ Executando' : '❌ Parado'),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Salvar Configurações')
                ->action('save'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('startBot')
                ->label('Iniciar Bot')
                ->icon('heroicon-o-play')
                ->color('success')
                ->action('startBot')
                ->visible(fn (): bool => !$this->botRunning),
            
            Action::make('stopBot')
                ->label('Parar Bot')
                ->icon('heroicon-o-stop')
                ->color('danger')
                ->action('stopBot')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->botRunning),
            
            Action::make('restartBot')
                ->label('Reiniciar Bot')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->action('restartBot')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->botRunning),
            
            Action::make('refreshStatus')
                ->label('Atualizar Status')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action('refreshStatus'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = Settings::first();
        if (!$settings) {
            $settings = new Settings();
        }

        $settings->twilio_sid = $data['twilio_sid'] ?? null;
        $settings->twilio_auth_token = $data['twilio_auth_token'] ?? null;
        $settings->twilio_whatsapp_number = $data['twilio_whatsapp_number'] ?? null;
        $settings->whatsapp_bot_enabled = $data['whatsapp_bot_enabled'] ?? false;
        $settings->save();

        Notification::make()
            ->title('Configurações salvas com sucesso!')
            ->success()
            ->send();
    }

    public function startBot(): void
    {
        try {
            // Verificar se o diretório do bot existe
            $botPath = base_path('whatsapp-bot');
            if (!is_dir($botPath)) {
                throw new \Exception('Diretório do bot WhatsApp não encontrado');
            }

            // Iniciar o bot usando PM2
            $result = Process::path($botPath)->run('pm2 start bot.js --name whatsapp-bot');
            
            if ($result->successful()) {
                $this->botRunning = true;
                $this->botStatus = 'connecting';
                
                Notification::make()
                    ->title('Bot iniciado com sucesso!')
                    ->body('O bot WhatsApp está sendo iniciado. Aguarde alguns segundos para a conexão.')
                    ->success()
                    ->send();
            } else {
                throw new \Exception('Erro ao iniciar o bot: ' . $result->errorOutput());
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Erro ao iniciar o bot')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }

        $this->checkBotStatus();
    }

    public function stopBot(): void
    {
        try {
            $result = Process::run('pm2 stop whatsapp-bot');
            
            if ($result->successful()) {
                $this->botRunning = false;
                $this->botStatus = 'disconnected';
                
                Notification::make()
                    ->title('Bot parado com sucesso!')
                    ->success()
                    ->send();
            } else {
                throw new \Exception('Erro ao parar o bot: ' . $result->errorOutput());
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Erro ao parar o bot')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }

        $this->checkBotStatus();
    }

    public function restartBot(): void
    {
        try {
            $result = Process::run('pm2 restart whatsapp-bot');
            
            if ($result->successful()) {
                $this->botStatus = 'connecting';
                
                Notification::make()
                    ->title('Bot reiniciado com sucesso!')
                    ->body('O bot WhatsApp está sendo reiniciado.')
                    ->success()
                    ->send();
            } else {
                throw new \Exception('Erro ao reiniciar o bot: ' . $result->errorOutput());
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Erro ao reiniciar o bot')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }

        $this->checkBotStatus();
    }

    public function refreshStatus(): void
    {
        $this->checkBotStatus();
        
        Notification::make()
            ->title('Status atualizado!')
            ->success()
            ->send();
    }

    private function checkBotStatus(): void
    {
        try {
            // Verificar se o processo está rodando com PM2
            $result = Process::run('pm2 jlist');
            
            if ($result->successful()) {
                $processes = json_decode($result->output(), true);
                $botProcess = collect($processes)->firstWhere('name', 'whatsapp-bot');
                
                if ($botProcess) {
                    $this->botRunning = $botProcess['pm2_env']['status'] === 'online';
                    $this->botStatus = $this->botRunning ? 'connected' : 'disconnected';
                } else {
                    $this->botRunning = false;
                    $this->botStatus = 'disconnected';
                }
            } else {
                $this->botRunning = false;
                $this->botStatus = 'error';
            }
        } catch (\Exception $e) {
            $this->botRunning = false;
            $this->botStatus = 'error';
        }
    }

    public function generateQrCode(): void
    {
        // Esta função seria implementada para gerar o QR code
        // Por enquanto, vamos simular
        $this->qrCode = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';
        
        Notification::make()
            ->title('QR Code gerado!')
            ->body('Escaneie o QR Code com seu WhatsApp para conectar o bot.')
            ->success()
            ->send();
    }
}