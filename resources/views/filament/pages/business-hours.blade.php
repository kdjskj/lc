<x-filament::page>
    <div class="space-y-6">
        <x-filament::card>
            <div class="p-4 bg-blue-50 border border-blue-200 rounded">
                <h3 class="font-medium text-blue-800 mb-2">Informações sobre Horários de Funcionamento</h3>
                <p class="text-sm text-blue-700">
                    Configure os horários de funcionamento do seu estabelecimento. Estes horários serão exibidos na página do cliente e utilizados para controlar quando pedidos podem ser feitos.
                </p>
            </div>
        </x-filament::card>

        <form wire:submit.prevent="save">
            {{ $this->form }}

            <div class="mt-6 flex justify-end">
                {{ $this->getFormActions() }}
            </div>
        </form>
    </div>
</x-filament::page>
