<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Order;
use App\Models\Deliverer;
use Illuminate\Support\Collection;

class DelivererPayments extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static string $view = 'filament.pages.deliverer-payments';

    public $deliverers;
    public $selectedDelivererId = null;
    public $delivererOrders;
    public $totalToPay = 0;

    public function mount(): void
    {
        $this->deliverers = Deliverer::all();
        $this->delivererOrders = new Collection();
    }

    public function updatedSelectedDelivererId(): void
    {
        if ($this->selectedDelivererId) {
            $this->delivererOrders = Order::where('deliverer_id', $this->selectedDelivererId)
                                        ->where('status', 'delivered')
                                        ->get();
            $this->calculateTotalToPay();
        } else {
            $this->delivererOrders = new Collection();
            $this->totalToPay = 0;
        }
    }

    private function calculateTotalToPay(): void
    {
        // Example: R$ 5.00 per delivered order
        $this->totalToPay = $this->delivererOrders->count() * 5.00;
    }
}
