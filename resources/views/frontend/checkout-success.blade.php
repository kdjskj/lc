@extends('frontend.layout')

@section('title', 'Pedido Confirmado - Lanchonete')

@section('content')
<div class="max-w-4xl mx-auto text-center">
    <!-- Ícone de Sucesso -->
    <div class="mb-8">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-green-100 rounded-full mb-4">
            <i class="fas fa-check text-4xl text-green-600"></i>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">
            Pedido Confirmado!
        </h1>
        <p class="text-lg text-gray-600">
            Seu pedido foi recebido com sucesso e está sendo preparado.
        </p>
    </div>

    <!-- Detalhes do Pedido -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8 text-left">
        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-receipt mr-2 text-purple-600"></i>
            Detalhes do Pedido #{{ $order->id }}
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Dados do Cliente -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">Dados do Cliente</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <div><strong>Nome:</strong> {{ $order->customer_name }}</div>
                    <div><strong>WhatsApp:</strong> {{ $order->customer_whatsapp }}</div>
                </div>
            </div>
            
            <!-- Endereço de Entrega -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">Endereço de Entrega</h3>
                <div class="text-sm text-gray-600">
                    <div>{{ $order->customer_address }}</div>
                    @if($order->customer_address_reference)
                    <div><strong>Referência:</strong> {{ $order->customer_address_reference }}</div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Itens do Pedido -->
        <div class="mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Itens do Pedido</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-start p-3 bg-gray-50 rounded-lg">
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-800">{{ $item->product->name }}</h4>
                        
                        @if(!empty($item->selected_flavors) || !empty($item->selected_addons) || !empty($item->selected_complements) || !empty($item->selected_drinks))
                        <div class="text-xs text-gray-600 mt-1">
                            @if(!empty($item->selected_flavors))
                            <div>Sabor: {{ implode(', ', $item->selected_flavors) }}</div>
                            @endif
                            @if(!empty($item->selected_addons))
                            <div>Adicionais: {{ implode(', ', $item->selected_addons) }}</div>
                            @endif
                            @if(!empty($item->selected_complements))
                            <div>Complementos: {{ implode(', ', $item->selected_complements) }}</div>
                            @endif
                            @if(!empty($item->selected_drinks))
                            <div>Bebidas: {{ implode(', ', $item->selected_drinks) }}</div>
                            @endif
                        </div>
                        @endif
                        
                        @if($item->observations)
                        <div class="text-xs text-gray-600 mt-1">
                            <strong>Obs:</strong> {{ $item->observations }}
                        </div>
                        @endif
                        
                        <div class="text-sm text-gray-600 mt-1">
                            Qtd: {{ $item->quantity }} x R$ {{ number_format($item->price, 2, ',', '.') }}
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <span class="font-semibold text-gray-800">
                            R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Pagamento e Total -->
        <div class="border-t pt-4">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600">Forma de Pagamento:</span>
                <span class="font-semibold">{{ $order->payment_method }}</span>
            </div>
            
            @if($order->change_due)
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600">Troco para:</span>
                <span class="font-semibold">R$ {{ number_format($order->change_due, 2, ',', '.') }}</span>
            </div>
            @endif
            
            <div class="flex justify-between items-center text-lg font-bold text-red-600 pt-2 border-t">
                <span>Total:</span>
                <span>R$ {{ number_format($order->total_price, 2, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Status do Pedido -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-bold text-yellow-800 mb-2 flex items-center justify-center">
            <i class="fas fa-clock mr-2"></i>
            Status: Aguardando Confirmação
        </h3>
        <p class="text-yellow-700">
            Seu pedido está sendo analisado. Em breve entraremos em contato pelo WhatsApp para confirmar os detalhes.
        </p>
    </div>

    <!-- Ações -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        @if($settings && $settings->whatsapp_phone)
        <a href="https://wa.me/{{ $settings->whatsapp_phone }}?text=Olá! Gostaria de acompanhar meu pedido #{{ $order->id }}" 
           target="_blank"
           class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
            <i class="fab fa-whatsapp mr-2"></i>
            Falar no WhatsApp
        </a>
        @endif
        
        <a href="{{ route('home') }}" 
           class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
            <i class="fas fa-home mr-2"></i>
            Voltar ao Início
        </a>
    </div>

    <!-- Informações Adicionais -->
    <div class="mt-8 text-center text-gray-600">
        <p class="text-sm">
            <i class="fas fa-info-circle mr-1"></i>
            Tempo estimado de entrega: 30-45 minutos
        </p>
        @if($settings && $settings->opening_hours)
        <p class="text-sm mt-2">
            <i class="fas fa-clock mr-1"></i>
            Horário de funcionamento: {{ $settings->opening_hours }}
        </p>
        @endif
    </div>
</div>
@endsection

