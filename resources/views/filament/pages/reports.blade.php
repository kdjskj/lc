<x-filament-panels::page>
    <h1 class="text-2xl font-bold mb-6">Relatórios Detalhados</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-filament::card class="p-4">
            <h3 class="text-lg font-semibold">Total de Pedidos</h3>
            <p class="text-3xl font-bold text-primary-600">{{ $totalOrders }}</p>
        </x-filament::card>
        <x-filament::card class="p-4">
            <h3 class="text-lg font-semibold">Produtos Cadastrados</h3>
            <p class="text-3xl font-bold text-primary-600">{{ $registeredProducts }}</p>
        </x-filament::card>
        <x-filament::card class="p-4">
            <h3 class="text-lg font-semibold">Clientes Ativos</h3>
            <p class="text-3xl font-bold text-primary-600">{{ $activeCustomers }}</p>
        </x-filament::card>
        <x-filament::card class="p-4">
            <h3 class="text-lg font-semibold">Vendas Confirmadas</h3>
            <p class="text-3xl font-bold text-primary-600">R$ {{ number_format($confirmedSales, 2, ",", ".") }}</p>
        </x-filament::card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <x-filament::card class="p-4">
            <h3 class="text-lg font-semibold mb-4">Evolução de Vendas (Últimos 30 Dias)</h3>
            <canvas id="salesChart"></canvas>
        </x-filament::card>

        <div class="grid grid-cols-1 gap-4">
            <x-filament::card class="p-4">
                <h3 class="text-lg font-semibold mb-4">Top 5 Produtos Vendidos</h3>
                <ul class="space-y-2">
                    @foreach($topSellingProducts as $product)
                        <li class="flex justify-between items-center">
                            <span>{{ $product->name }}</span>
                            <span class="font-bold">{{ $product->total_quantity }}</span>
                        </li>
                    @endforeach
                </ul>
            </x-filament::card>

            <x-filament::card class="p-4">
                <h3 class="text-lg font-semibold mb-4">Top 5 Clientes VIP</h3>
                <ul class="space-y-2">
                    @foreach($vipCustomers as $customer)
                        <li class="flex justify-between items-center">
                            <span>{{ $customer->customer_name }}</span>
                            <span class="font-bold">R$ {{ number_format($customer->total_spent, 2, ",", ".") }}</span>
                        </li>
                    @endforeach
                </ul>
            </x-filament::card>
        </div>
    </div>

    @push("scripts")
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const salesData = @json($salesEvolutionData);
            const labels = salesData.map(data => data.date);
            const data = salesData.map(data => data.total);

            const ctx = document.getElementById("salesChart").getContext("2d");
            new Chart(ctx, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Vendas",
                        data: data,
                        borderColor: "rgb(220, 38, 38)",
                        backgroundColor: "rgba(220, 38, 38, 0.2)",
                        fill: true,
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        },
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    @endpush
</x-filament-panels::page>

