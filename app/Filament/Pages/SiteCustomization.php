<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Models\Settings;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class SiteCustomization extends Page implements HasForms
{
    use InteractsWithForms;
    
    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static string $view = 'filament.pages.site-customization';
    protected static ?string $navigationLabel = 'Customização do Site';
    protected static ?string $title = 'Customização do Site';
    protected static ?string $navigationGroup = 'Configurações';
    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Settings::first();
        $siteColors = json_decode($settings->site_colors ?? '{}', true);

        $this->form->fill([
            'primary_color' => $siteColors['primary'] ?? '#DC2626',
            'secondary_color' => $siteColors['secondary'] ?? '#16A34A',
            'accent_color' => $siteColors['accent'] ?? '#EAB308',
            'background_color' => $siteColors['background'] ?? '#FFFFFF',
            'text_color' => $siteColors['text'] ?? '#1F2937',
            'button_color' => $siteColors['button'] ?? '#DC2626',
            'button_text_color' => $siteColors['button_text'] ?? '#FFFFFF',
            'header_color' => $siteColors['header'] ?? '#1F2937',
            'footer_color' => $siteColors['footer'] ?? '#374151',
            'card_background' => $siteColors['card_background'] ?? '#F9FAFB',
            'border_color' => $siteColors['border'] ?? '#E5E7EB',
            'success_color' => $siteColors['success'] ?? '#10B981',
            'warning_color' => $siteColors['warning'] ?? '#F59E0B',
            'error_color' => $siteColors['error'] ?? '#EF4444',
            'favicon' => $settings->favicon ?? null,
            'og_image' => $settings->og_image ?? null,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Cores Principais')
                    ->description('Configure as cores principais do seu site')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\ColorPicker::make('primary_color')
                                    ->label('Cor Primária')
                                    ->helperText('Cor principal do site (vermelho padrão)')
                                    ->required()
                                    ->default('#DC2626'),
                                Forms\Components\ColorPicker::make('secondary_color')
                                    ->label('Cor Secundária')
                                    ->helperText('Cor secundária (verde padrão)')
                                    ->required()
                                    ->default('#16A34A'),
                                Forms\Components\ColorPicker::make('accent_color')
                                    ->label('Cor de Destaque')
                                    ->helperText('Cor para elementos de destaque (amarelo padrão)')
                                    ->required()
                                    ->default('#EAB308'),
                            ]),
                    ]),

                Forms\Components\Section::make('Cores de Fundo e Texto')
                    ->description('Configure as cores de fundo e texto')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\ColorPicker::make('background_color')
                                    ->label('Cor de Fundo')
                                    ->helperText('Cor de fundo principal do site')
                                    ->required()
                                    ->default('#FFFFFF'),
                                Forms\Components\ColorPicker::make('text_color')
                                    ->label('Cor do Texto')
                                    ->helperText('Cor principal do texto')
                                    ->required()
                                    ->default('#1F2937'),
                                Forms\Components\ColorPicker::make('card_background')
                                    ->label('Fundo dos Cards')
                                    ->helperText('Cor de fundo dos cards de produtos')
                                    ->required()
                                    ->default('#F9FAFB'),
                            ]),
                    ]),

                Forms\Components\Section::make('Cores dos Botões')
                    ->description('Configure as cores dos botões')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\ColorPicker::make('button_color')
                                    ->label('Cor dos Botões')
                                    ->helperText('Cor de fundo dos botões')
                                    ->required()
                                    ->default('#DC2626'),
                                Forms\Components\ColorPicker::make('button_text_color')
                                    ->label('Cor do Texto dos Botões')
                                    ->helperText('Cor do texto dentro dos botões')
                                    ->required()
                                    ->default('#FFFFFF'),
                            ]),
                    ]),

                Forms\Components\Section::make('Cores de Layout')
                    ->description('Configure as cores do cabeçalho, rodapé e bordas')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\ColorPicker::make('header_color')
                                    ->label('Cor do Cabeçalho')
                                    ->helperText('Cor de fundo do cabeçalho')
                                    ->required()
                                    ->default('#1F2937'),
                                Forms\Components\ColorPicker::make('footer_color')
                                    ->label('Cor do Rodapé')
                                    ->helperText('Cor de fundo do rodapé')
                                    ->required()
                                    ->default('#374151'),
                                Forms\Components\ColorPicker::make('border_color')
                                    ->label('Cor das Bordas')
                                    ->helperText('Cor das bordas e divisores')
                                    ->required()
                                    ->default('#E5E7EB'),
                            ]),
                    ]),

                Forms\Components\Section::make('Cores de Status')
                    ->description('Configure as cores para mensagens de status')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\ColorPicker::make('success_color')
                                    ->label('Cor de Sucesso')
                                    ->helperText('Cor para mensagens de sucesso')
                                    ->required()
                                    ->default('#10B981'),
                                Forms\Components\ColorPicker::make('warning_color')
                                    ->label('Cor de Aviso')
                                    ->helperText('Cor para mensagens de aviso')
                                    ->required()
                                    ->default('#F59E0B'),
                                Forms\Components\ColorPicker::make('error_color')
                                    ->label('Cor de Erro')
                                    ->helperText('Cor para mensagens de erro')
                                    ->required()
                                    ->default('#EF4444'),
                            ]),
                    ]),

                Forms\Components\Section::make('Imagens e Ícones')
                    ->description('Configure o favicon e imagem para redes sociais')
                    ->schema([
                        Forms\Components\FileUpload::make('favicon')
                            ->label('Favicon')
                            ->helperText('Ícone que aparece na aba do navegador (formato .ico ou .png)')
                            ->acceptedFileTypes(['image/x-icon', 'image/png'])
                            ->directory('site-assets')
                            ->image()
                            ->maxSize(512),
                        Forms\Components\FileUpload::make('og_image')
                            ->label('Imagem para Redes Sociais')
                            ->helperText('Imagem que aparece quando o site é compartilhado no WhatsApp, Facebook, etc.')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
                            ->directory('site-assets')
                            ->image()
                            ->maxSize(2048),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Salvar Customizações')
                ->action('save')
                ->color('primary'),
            Action::make('reset')
                ->label('Restaurar Padrão')
                ->color('gray')
                ->action('resetToDefault')
                ->requiresConfirmation()
                ->modalHeading('Restaurar configurações padrão?')
                ->modalDescription('Esta ação irá restaurar todas as cores para os valores padrão. Esta ação não pode ser desfeita.')
                ->modalSubmitActionLabel('Sim, restaurar'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $siteColors = [
            'primary' => $data['primary_color'],
            'secondary' => $data['secondary_color'],
            'accent' => $data['accent_color'],
            'background' => $data['background_color'],
            'text' => $data['text_color'],
            'button' => $data['button_color'],
            'button_text' => $data['button_text_color'],
            'header' => $data['header_color'],
            'footer' => $data['footer_color'],
            'card_background' => $data['card_background'],
            'border' => $data['border_color'],
            'success' => $data['success_color'],
            'warning' => $data['warning_color'],
            'error' => $data['error_color'],
        ];

        $settings = Settings::first();
        if (!$settings) {
            $settings = new Settings();
        }

        $settings->site_colors = json_encode($siteColors);
        $settings->favicon = $data['favicon'] ?? null;
        $settings->og_image = $data['og_image'] ?? null;
        $settings->save();

        // Limpar cache se estiver usando
        if (function_exists('cache')) {
            cache()->forget('site_settings');
        }

        Notification::make()
            ->title('Customizações salvas com sucesso!')
            ->body('As alterações serão aplicadas na próxima atualização da página do cliente.')
            ->success()
            ->send();
    }

    public function resetToDefault(): void
    {
        $defaultColors = [
            'primary' => '#DC2626',
            'secondary' => '#16A34A',
            'accent' => '#EAB308',
            'background' => '#FFFFFF',
            'text' => '#1F2937',
            'button' => '#DC2626',
            'button_text' => '#FFFFFF',
            'header' => '#1F2937',
            'footer' => '#374151',
            'card_background' => '#F9FAFB',
            'border' => '#E5E7EB',
            'success' => '#10B981',
            'warning' => '#F59E0B',
            'error' => '#EF4444',
        ];

        $settings = Settings::first();
        if (!$settings) {
            $settings = new Settings();
        }

        $settings->site_colors = json_encode($defaultColors);
        $settings->save();

        // Atualizar o formulário com os valores padrão
        $this->form->fill([
            'primary_color' => $defaultColors['primary'],
            'secondary_color' => $defaultColors['secondary'],
            'accent_color' => $defaultColors['accent'],
            'background_color' => $defaultColors['background'],
            'text_color' => $defaultColors['text'],
            'button_color' => $defaultColors['button'],
            'button_text_color' => $defaultColors['button_text'],
            'header_color' => $defaultColors['header'],
            'footer_color' => $defaultColors['footer'],
            'card_background' => $defaultColors['card_background'],
            'border_color' => $defaultColors['border'],
            'success_color' => $defaultColors['success'],
            'warning_color' => $defaultColors['warning'],
            'error_color' => $defaultColors['error'],
            'favicon' => null,
            'og_image' => null,
        ]);

        // Limpar cache se estiver usando
        if (function_exists('cache')) {
            cache()->forget('site_settings');
        }

        Notification::make()
            ->title('Configurações restauradas!')
            ->body('Todas as cores foram restauradas para os valores padrão.')
            ->success()
            ->send();
    }

    // Método auxiliar para obter o estado atual das cores
    public function getCurrentColors(): array
    {
        $state = $this->form->getState();
        
        return [
            'primary_color' => $state['primary_color'] ?? '#DC2626',
            'secondary_color' => $state['secondary_color'] ?? '#16A34A',
            'accent_color' => $state['accent_color'] ?? '#EAB308',
            'background_color' => $state['background_color'] ?? '#FFFFFF',
            'text_color' => $state['text_color'] ?? '#1F2937',
            'button_color' => $state['button_color'] ?? '#DC2626',
            'button_text_color' => $state['button_text_color'] ?? '#FFFFFF',
            'header_color' => $state['header_color'] ?? '#1F2937',
            'footer_color' => $state['footer_color'] ?? '#374151',
            'card_background' => $state['card_background'] ?? '#F9FAFB',
            'border_color' => $state['border_color'] ?? '#E5E7EB',
            'success_color' => $state['success_color'] ?? '#10B981',
            'warning_color' => $state['warning_color'] ?? '#F59E0B',
            'error_color' => $state['error_color'] ?? '#EF4444',
        ];
    }
}