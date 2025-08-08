<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Reports extends Page
{
   protected static ?string $navigationIcon = 'heroicon-o-document-text';


    protected static string $view = 'filament.pages.reports';

    public $totalOrders;
    public $registeredProducts;
    public $activeCustomers;
    public $confirmedSales;
    public $salesEvolutionData;
    public $topSellingProducts;
    public $vipCustomers;

    public function mount(): void
    {
        $this->totalOrders = Order::count();
        $this->registeredProducts = Product::count();
        $this->activeCustomers = User::count(); // Assuming all users are customers
        $this->confirmedSales = Order::where('status', 'delivered')->sum('total_price');

        // Sales Evolution (last 30 days)
        $this->salesEvolutionData = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->where('status', 'delivered')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Top Selling Products (delivered orders)
        $this->topSellingProducts = Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->where('orders.status', 'delivered')
            ->groupBy('products.name')
            ->orderBy('total_quantity', 'DESC')
            ->limit(5)
            ->get();

        // VIP Customers (top 5 by total spent on delivered orders)
        $this->vipCustomers = Order::select('customer_name', DB::raw('SUM(total_price) as total_spent'))
            ->where('status', 'delivered')
            ->groupBy('customer_name')
            ->orderBy('total_spent', 'DESC')
            ->limit(5)
            ->get();
    }
}
