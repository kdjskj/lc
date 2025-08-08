@extends('frontend.layout')

@section('title', 'Carrinho - Lanchonete')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 flex items-center">
        <i class="fas fa-shopping-cart mr-3 text-red-600"></i>
        Meu Carrinho
    </h1>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    @if(count($cart) > 0)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
        <div class="divide-y divide-gray-200">
            @foreach($cart as $item)
            <div class="p-4 md:p-6">
                <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
                    <!-- Imagem do Produto -->
                    <div class="flex-shrink-0">
                        @if($item['product_image'])
                        <img src="{{ Storage::url($item['product_image']) }}" alt="{{ $item['product_name'] }}" 
                             class="w-20 h-20 object-cover rounded-lg">
                        @else
                        <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                        @endif
                    </div>

                    <!-- Detalhes do Item -->
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $item['product_name'] }}</h3>
                        
                        <!-- Variações Selecionadas -->
                        @if(!empty($item['variants']))
                        <div class="text-sm text-gray-600 mb-2">
                            @if(isset($item['variants']['flavor']))
                            <div><strong>Sabor:</strong> {{ $item['variants']['flavor'] }}</div>
                            @endif
                            
                            @if(isset($item['variants']['addons']) && count($item['variants']['addons']) > 0)
                            <div><strong>Adicionais:</strong> {{ implode(', ', $item['variants']['addons']) }}</div>
                            @endif
                            
                            @if(isset($item['variants']['complements']) && count($item['variants']['complements']) > 0)
                            <div><strong>Complementos:</strong> {{ implode(', ', $item['variants']['complements']) }}</div>
                            @endif
                            
                            @if(isset($item['variants']['drinks']) && count($item['variants']['drinks']) > 0)
                            <div><strong>Bebidas:</strong> {{ implode(', ', $item['variants']['drinks']) }}</div>
                            @endif
                        </div>
                        @endif
                        
                        <!-- Observações -->
                        @if(!empty($item['observations']))
                        <div class="text-sm text-gray-600 mb-2">
                            <strong>Observações:</strong> {{ $item['observations'] }}
                        </div>
                        @endif
                        
                        <!-- Preço e Quantidade -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <span class="text-lg font-bold text-red-600">
                                    R$ {{ number_format($item['price'], 2, ',', '.') }}
                                </span>
                                <span class="text-gray-600">
                                    Qtd: {{ $item['quantity'] }}
                                </span>
                            </div>
                            
                            <div class="text-lg font-bold text-gray-800">
                                R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <!-- Botão Remover -->
                    <div class="flex-shrink-0">
                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    onclick="return confirm('Tem certeza que deseja remover este item?')"
                                    class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-lg transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Resumo do Pedido -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Resumo do Pedido</h2>
        
        <div class="space-y-2 mb-4">
            <div class="flex justify-between">
                <span>Subtotal ({{ count($cart) }} {{ count($cart) == 1 ? 'item' : 'itens' }}):</span>
                <span class="font-semibold">R$ {{ number_format($total, 2, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold text-red-600 pt-2 border-t">
                <span>Total:</span>
                <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('checkout.index') }}" 
               class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold text-center transition-colors">
                <i class="fas fa-credit-card mr-2"></i>
                Finalizar Pedido
            </a>
            
            <a href="{{ route('home') }}" 
               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 px-6 rounded-lg font-semibold text-center transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Continuar Comprando
            </a>
        </div>
    </div>

    @else
    <!-- Carrinho Vazio -->
    <div class="bg-white rounded-lg shadow-lg p-8 text-center">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-600 mb-2">Seu carrinho está vazio</h2>
        <p class="text-gray-500 mb-6">Adicione alguns produtos deliciosos ao seu carrinho!</p>
        
        <a href="{{ route('home') }}" 
           class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
            <i class="fas fa-utensils mr-2"></i>
            Ver Cardápio
        </a>
    </div>
    @endif
</div>
@endsection

