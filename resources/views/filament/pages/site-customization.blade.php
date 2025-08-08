<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v11a3 3 0 106 0V4a2 2 0 00-2-2H4zM3 15a1 1 0 011-1h1a1 1 0 011 1v1a1 1 0 01-1 1H4a1 1 0 01-1-1v-1zm6-11a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V4zm6 7a1 1 0 011-1h1a1 1 0 011 1v3a1 1 0 01-1 1h-1a1 1 0 01-1-1v-3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-purple-800">
                        Personalização Visual do Site
                    </h3>
                    <div class="mt-2 text-sm text-purple-700">
                        <p>Customize a aparência do seu site de delivery. Todas as alterações serão aplicadas automaticamente na página do cliente.</p>
                        <ul class="list-disc list-inside mt-2">
                            <li>Escolha cores que combinem com a identidade da sua marca</li>
                            <li>Configure o favicon e imagem para redes sociais</li>
                            <li>Use o botão "Restaurar Padrão" para voltar às cores originais</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview das cores -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Preview das Cores</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg mx-auto mb-2" style="background-color: {{ $this->data['primary_color'] ?? '#DC2626' }}"></div>
                    <p class="text-xs text-gray-600">Primária</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg mx-auto mb-2" style="background-color: {{ $this->data['secondary_color'] ?? '#16A34A' }}"></div>
                    <p class="text-xs text-gray-600">Secundária</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg mx-auto mb-2" style="background-color: {{ $this->data['accent_color'] ?? '#EAB308' }}"></div>
                    <p class="text-xs text-gray-600">Destaque</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg border mx-auto mb-2" style="background-color: {{ $this->data['background_color'] ?? '#FFFFFF' }}"></div>
                    <p class="text-xs text-gray-600">Fundo</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg mx-auto mb-2" style="background-color: {{ $this->data['button_color'] ?? '#DC2626' }}"></div>
                    <p class="text-xs text-gray-600">Botões</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg mx-auto mb-2" style="background-color: {{ $this->data['success_color'] ?? '#10B981' }}"></div>
                    <p class="text-xs text-gray-600">Sucesso</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-lg mx-auto mb-2" style="background-color: {{ $this->data['error_color'] ?? '#EF4444' }}"></div>
                    <p class="text-xs text-gray-600">Erro</p>
                </div>
            </div>
        </div>

        <form wire:submit="save">
            {{ $this->form }}
            
            <div class="flex justify-end space-x-3 mt-6">
                @foreach($this->getFormActions() as $action)
                    {{ $action }}
                @endforeach
            </div>
        </form>
    </div>
</x-filament-panels::page>