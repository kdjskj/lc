<x-filament-panels::page>
    <h1 class="text-2xl font-bold mb-6">Cálculo de Pagamentos para Entregadores</h1>

    <x-filament::card class="p-4 mb-6">
        <div class="flex items-center space-x-4">
            <label for="deliverer-select" class="text-lg font-semibold">Selecionar Entregador:</label>
            <select
                id="deliverer-select"
                wire:model.live="selectedDelivererId"
                class="block w-full max-w-xs rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
            >
                <option value="">-- Selecione um Entregador --</option>
                @foreach($deliverers as $deliverer)
                    <option value="{{ $deliverer->id }}">{{ $deliverer->name }}</option>
                @endforeach
            </select>
        </div>
    </x-filament::card>

    @if($selectedDelivererId)
        <x-filament::card class="p-4 mb-6">
            <h2 class="text-xl font-bold mb-4">Pedidos Entregues por {{ $deliverers->firstWhere("id", $selectedDelivererId)->name }}</h2>

            @if($delivererOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pedido</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor Total</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($delivererOrders as $order)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->customer_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">R$ {{ number_format($order->total_price, 2, ",", ".") }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format("d/m/Y H:i") }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-right">
                    <p class="text-xl font-bold">Total a Pagar: <span class="text-primary-600">R$ {{ number_format($totalToPay, 2, ",", ".") }}</span></p>
                </div>
            @else
                <p class="text-gray-600">Nenhum pedido entregue encontrado para este entregador.</p>
            @endif
        </x-filament::card>
    @elseif($deliverers->isEmpty())
        <p class="text-gray-600">Nenhum entregador cadastrado. Por favor, cadastre entregadores para usar esta funcionalidade.</p>
    @else
        <p class="text-gray-600">Selecione um entregador para ver os pedidos entregues e calcular o pagamento.</p>
    @endif
</x-filament-panels::page>

