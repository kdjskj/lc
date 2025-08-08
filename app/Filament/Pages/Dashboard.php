<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Settings;
use Carbon\Carbon;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.dashboard';

    public $ordersToday;
    public $totalCustomers;
    public $activeProducts;
    public $pendingOrders;
    public $deliveredOrders;
    public $newOrderSoundEnabled;
    public $newOrderSoundFile;

    public function mount(): void
    {
        $this->updateStats();
        $settings = Settings::first();
        $this->newOrderSoundEnabled = $settings->new_order_sound_enabled ?? false;
        $this->newOrderSoundFile = $settings->new_order_sound_file ? asset('storage/' . $settings->new_order_sound_file) : null;
    }

    public function updateStats(): void
    {
        $this->ordersToday = Order::whereDate('created_at', Carbon::today())->count();
        $this->totalCustomers = User::count(); // Assuming all users are customers for now
        $this->activeProducts = Product::where('status', true)->count();
        $this->pendingOrders = Order::where('status', 'pending')->count();
        $this->deliveredOrders = Order::where('status', 'delivered')->count();
    }

    public function checkNewOrders(): void
    {
        // This method will be called by JavaScript to check for new orders
        // and trigger the sound if enabled.
        // For now, we'll just update stats. Real-time check would involve websockets or polling.
        $this->updateStats();
    }
}


