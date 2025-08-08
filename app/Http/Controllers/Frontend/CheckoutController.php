<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Settings;
use App\Models\User;
use App\Models\Neighborhood;
use Illuminate\Support\Facades\Hash;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $settings = Settings::first();
        $neighborhoods = Neighborhood::where('active', true)->orderBy('name')->get();
        
        return view('frontend.checkout', compact('cart', 'total', 'settings', 'neighborhoods'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_whatsapp' => 'required|string|max:255',
            'customer_address' => 'required|string',
            'customer_address_reference' => 'nullable|string|max:255',
            'neighborhood_id' => 'required|exists:neighborhoods,id',
            'payment_method' => 'required|string|max:255',
            'change_due' => 'nullable|numeric|min:0',
        ]);
        
        $cart = session('cart', []);
        
        if (empty($cart)) {
            // Se o carrinho estiver vazio, redireciona para evitar pedidos duplicados
            return redirect()->route('home')->with('error', 'Seu carrinho está vazio ou o pedido já foi processado!');
        }
        
        // Buscar bairro selecionado
        $neighborhood = Neighborhood::findOrFail($request->neighborhood_id);
        $deliveryFee = $neighborhood->delivery_fee ?? 0;
        
        // Calcular total
        $itemsTotal = 0;
        foreach ($cart as $item) {
            $itemsTotal += $item['price'] * $item['quantity'];
        }
        $total = $itemsTotal + $deliveryFee;
        
        // Criar ou encontrar usuário
        $user = $this->createOrFindUser($request->customer_name, $request->customer_whatsapp);
        
        // Criar pedido
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_whatsapp' => $request->customer_whatsapp,
            'customer_address' => $request->customer_address,
            'customer_address_reference' => $request->customer_address_reference,
            'neighborhood_id' => $request->neighborhood_id,
            'delivery_fee' => $deliveryFee,
            'payment_method' => $request->payment_method,
            'change_due' => $request->change_due,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        // Disparar evento de novo pedido
        event(new \App\Events\NewOrder($order));
        
        // Criar itens do pedido
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'selected_flavors' => isset($item['variants']['flavor']) ? [$item['variants']['flavor']] : [],
                'selected_addons' => $item['variants']['addons'] ?? [],
                'selected_complements' => $item['variants']['complements'] ?? [],
                'selected_drinks' => $item['variants']['drinks'] ?? [],
                'observations' => $item['observations'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }
        
        // Limpar carrinho
        session()->forget("cart");

        // Gerar mensagem para WhatsApp
        $whatsappMessage = "*Novo Pedido - #" . $order->id . "*\n\n";
        $whatsappMessage .= "*Cliente:* " . $order->customer_name . "\n";
        $whatsappMessage .= "*WhatsApp:* " . $order->customer_whatsapp . "\n";
        $whatsappMessage .= "*Endereço:* " . $order->customer_address . "\n";
        $whatsappMessage .= "*Bairro:* " . $neighborhood->name . "\n";
        if ($order->customer_address_reference) {
            $whatsappMessage .= "*Referência:* " . $order->customer_address_reference . "\n";
        }
        $whatsappMessage .= "*Método de Pagamento:* " . $order->payment_method . "\n";
        if ($order->change_due > 0) {
            $whatsappMessage .= "*Troco para:* R$ " . number_format($order->change_due, 2, ",", ".") . "\n";
        }
        $whatsappMessage .= "\n*Itens do Pedido:*\n";

        foreach ($order->items as $item) {
            $whatsappMessage .= "- " . $item->quantity . "x " . $item->product->name . " (R$ " . number_format($item->price, 2, ",", ".") . ")\n";
            if (!empty($item->selected_flavors)) {
                $whatsappMessage .= "  Sabores: " . implode(", ", $item->selected_flavors) . "\n";
            }
            if (!empty($item->selected_addons)) {
                $whatsappMessage .= "  Adicionais: " . implode(", ", $item->selected_addons) . "\n";
            }
            if (!empty($item->selected_complements)) {
                $whatsappMessage .= "  Complementos: " . implode(", ", $item->selected_complements) . "\n";
            }
            if (!empty($item->selected_drinks)) {
                $whatsappMessage .= "  Bebidas: " . implode(", ", $item->selected_drinks) . "\n";
            }
            if ($item->observations) {
                $whatsappMessage .= "  Obs: " . $item->observations . "\n";
            }
        }

        $whatsappMessage .= "\n*Subtotal:* R$ " . number_format($itemsTotal, 2, ",", ".") . "\n";
        if ($deliveryFee > 0) {
            $whatsappMessage .= "*Taxa de Entrega:* R$ " . number_format($deliveryFee, 2, ",", ".") . "\n";
        }
        $whatsappMessage .= "*Total do Pedido:* R$ " . number_format($order->total_price, 2, ",", ".") . "\n";

        $settings = Settings::first();
        $whatsappPhone = $settings->whatsapp_phone ?? ""; // Obter o número do WhatsApp das configurações

        $whatsappUrl = "https://wa.me/" . preg_replace("/[^0-9]/", "", $whatsappPhone) . "?text=" . urlencode($whatsappMessage);

        return redirect()->away($whatsappUrl);
    }
    
    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        $settings = Settings::first();
        
        return view('frontend.checkout-success', compact('order', 'settings'));
    }
    
    /**
     * Criar ou encontrar usuário baseado no nome e WhatsApp
     */
    private function createOrFindUser($name, $whatsapp)
    {
        // Limpar o número de WhatsApp para busca
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
        
        // Tentar encontrar usuário existente pelo WhatsApp
        $user = User::where('phone', 'LIKE', '%' . $cleanWhatsapp . '%')->first();
        
        if (!$user) {
            // Criar novo usuário
            $user = User::create([
                'name' => $name,
                'email' => 'cliente@cliente.cliente', // Email padrão conforme solicitado
                'phone' => $whatsapp,
                'password' => Hash::make('password123'), // Senha padrão
                'email_verified_at' => now(),
            ]);
        } else {
            // Atualizar nome se necessário
            if ($user->name !== $name) {
                $user->update(['name' => $name]);
            }
        }
        
        return $user;
    }
    
    /**
     * API para buscar taxa de entrega de um bairro
     */
    public function getDeliveryFee(Request $request)
    {
        $neighborhoodId = $request->get('neighborhood_id');
        
        if (!$neighborhoodId) {
            return response()->json(['error' => 'Bairro não informado'], 400);
        }
        
        $neighborhood = Neighborhood::find($neighborhoodId);
        
        if (!$neighborhood) {
            return response()->json(['error' => 'Bairro não encontrado'], 404);
        }
        
        return response()->json([
            'neighborhood' => $neighborhood->name,
            'delivery_fee' => $neighborhood->delivery_fee,
            'formatted_fee' => $neighborhood->delivery_fee > 0 
                ? 'R$ ' . number_format($neighborhood->delivery_fee, 2, ',', '.') 
                : 'Grátis'
        ]);
    }
}
