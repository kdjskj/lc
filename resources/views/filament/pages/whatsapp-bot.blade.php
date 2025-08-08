<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.894A1 1 0 0018 16V3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800">
                        Gerenciamento do Bot WhatsApp
                    </h3>
                    <div class="mt-2 text-sm text-green-700">
                        <p>Configure e gerencie o bot do WhatsApp para atendimento automatizado aos clientes.</p>
                        <ul class="list-disc list-inside mt-2">
                            <li>Configure as credenciais do Twilio para integração</li>
                            <li>Inicie, pare ou reinicie o bot conforme necessário</li>
                            <li>Monitore o status da conexão em tempo real</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Status da Conexão</dt>
                            <dd class="text-lg font-medium text-gray-900">
                                @switch($this->botStatus)
                                    @case('connected')
                                        <span class="text-green-600">🟢 Conectado</span>
                                        @break
                                    @case('connecting')
                                        <span class="text-yellow-600">🟡 Conectando...</span>
                                        @break
                                    @case('disconnected')
                                        <span class="text-red-600">🔴 Desconectado</span>
                                        @break
                                    @case('error')
                                        <span class="text-red-600">❌ Erro</span>
                                        @break
                                    @default
                                        <span class="text-gray-600">❓ Desconhecido</span>
                                @endswitch
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Status do Processo</dt>
                            <dd class="text-lg font-medium text-gray-900">
                                @if($this->botRunning)
                                    <span class="text-green-600">✅ Executando</span>
                                @else
                                    <span class="text-red-600">❌ Parado</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Última Atualização</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ now()->format('H:i:s') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code Section -->
        @if($this->qrCode)
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">QR Code para Conexão</h3>
            <div class="flex flex-col items-center">
                <img src="{{ $this->qrCode }}" alt="QR Code WhatsApp" class="w-64 h-64 border border-gray-300 rounded-lg">
                <p class="mt-4 text-sm text-gray-600 text-center">
                    Escaneie este QR Code com seu WhatsApp para conectar o bot ao seu número.
                </p>
            </div>
        </div>
        @endif

        <!-- Logs Section -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Logs do Bot</h3>
            <div class="bg-gray-900 text-green-400 p-4 rounded-lg font-mono text-sm max-h-64 overflow-y-auto">
                <div>WhatsApp Bot Manager v1.0</div>
                <div>Status: {{ $this->botRunning ? 'Running' : 'Stopped' }}</div>
                <div>Connection: {{ $this->botStatus }}</div>
                <div>Last update: {{ now()->format('Y-m-d H:i:s') }}</div>
                @if($this->botRunning)
                <div class="text-green-300">✓ Bot is running and ready to receive messages</div>
                @else
                <div class="text-red-300">✗ Bot is not running</div>
                @endif
            </div>
        </div>

        <form wire:submit="save">
            {{ $this->form }}
            
            <div class="flex justify-end mt-6">
                @foreach($this->getFormActions() as $action)
                    {{ $action }}
                @endforeach
            </div>
        </form>
    </div>

    <script>
        // Auto-refresh status every 30 seconds
        setInterval(function() {
            @this.call('refreshStatus');
        }, 30000);
    </script>
</x-filament-panels::page>