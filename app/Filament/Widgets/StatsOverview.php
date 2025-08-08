<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $ordersToday = Order::whereDate('created_at', Carbon::today())->count();
        $totalCustomers = User::count();
        $activeProducts = Product::where('status', true)->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();

        return [
            Stat::make('Pedidos Hoje', $ordersToday)
                ->description('Pedidos recebidos hoje')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),
            Stat::make('Total Clientes', $totalCustomers)
                ->description('Número total de clientes')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Produtos Ativos', $activeProducts)
                ->description('Produtos disponíveis no cardápio')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
            Stat::make('Pedidos Pendentes', $pendingOrders)
                ->description('Pedidos aguardando ação')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Pedidos Entregues', $deliveredOrders)
                ->description('Pedidos finalizados com sucesso')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}

