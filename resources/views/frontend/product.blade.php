@extends('frontend.layout')

@section('title', $product->name . ' - Lanchonete')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('home') }}" class="hover:text-red-600">Início</a></li>
            <li><i class="fas fa-chevron-right text-xs"></i></li>
            <li><span class="text-gray-800">{{ $product->category->name }}</span></li>
            <li><i class="fas fa-chevron-right text-xs"></i></li>
            <li><span class="text-gray-800">{{ $product->name }}</span></li>
        </ol>
    </nav>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <!-- Imagem do Produto -->
            <div class="md:w-1/2">
                @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                     class="w-full h-64 md:h-96 object-cover">
                @else
                <div class="w-full h-64 md:h-96 bg-gray-200 flex items-center justify-center">
                    <i class="fas fa-image text-gray-400 text-6xl"></i>
                </div>
                @endif
            </div>

            <!-- Detalhes do Produto -->
            <div class="md:w-1/2 p-6">
                <div class="flex justify-between items-start mb-4">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">{{ $product->name }}</h1>
                    @if($product->promotion)
                    <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">
                        PROMOÇÃO
                    </span>
                    @endif
                </div>

                @if($product->description)
                <p class="text-gray-600 mb-6">{{ $product->description }}</p>
                @endif

                <div class="mb-6">
                    <span class="text-3xl font-bold text-red-600">
                        R$ <span id="product-price">{{ number_format($product->base_price, 2, ',', '.') }}</span>
                    </span>
                </div>

                <!-- Formulário de Personalização -->
                <form id="product-form" class="space-y-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Sabores -->
                    @if($product->category->allow_flavors && $flavors->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-star text-yellow-500 mr-2"></i>
                            Escolha o Sabor
                            @if($product->flavor_selection_type == 'multiple' || $product->flavor_selection_type == 'halves')
                                (Escolha até {{ $product->max_flavors }} sabores)
                            @endif
                        </h3>
                        <div class="space-y-2">
                            @foreach($flavors as $flavor)
                            <label class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <div class="flex items-center">
                                    @if($product->flavor_selection_type == 'single')
                                        <input type="radio" name="flavor" value="{{ $flavor->id }}" 
                                               data-price="{{ $flavor->additional_price }}" 
                                               class="mr-3 text-red-600 variant-option">
                                    @else
                                        <input type="checkbox" name="flavors[]" value="{{ $flavor->id }}" 
                                               data-price="{{ $flavor->additional_price }}" 
                                               class="mr-3 text-red-600 variant-option flavor-checkbox">
                                    @endif
                                    <span>{{ $flavor->name }}</span>
                                </div>
                                @if($flavor->additional_price > 0)
                                <span class="text-green-600 font-semibold">
                                    +R$ {{ number_format($flavor->additional_price, 2, ",", ".") }}
                                </span>
                                @endif
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Adicionais -->
                    @if($product->category->allow_addons && $addons->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-plus text-green-500 mr-2"></i>
                            Adicionais
                        </h3>
                        <div class="space-y-2">
                            @foreach($addons as $addon)
                            <label class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <div class="flex items-center">
                                    <input type="checkbox" name="addons[]" value="{{ $addon->id }}" 
                                           data-price="{{ $addon->additional_price }}" 
                                           class="mr-3 text-red-600 variant-option">
                                    <span>{{ $addon->name }}</span>
                                </div>
                                @if($addon->additional_price > 0)
                                <span class="text-green-600 font-semibold">
                                    +R$ {{ number_format($addon->additional_price, 2, ',', '.') }}
                                </span>
                                @endif
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Complementos -->
                    @if($product->category->allow_complements && $complements->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-utensils text-blue-500 mr-2"></i>
                            Complementos
                        </h3>
                        <div class="space-y-2">
                            @foreach($complements as $complement)
                            <label class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <div class="flex items-center">
                                    <input type="checkbox" name="complements[]" value="{{ $complement->id }}" 
                                           data-price="{{ $complement->additional_price }}" 
                                           class="mr-3 text-red-600 variant-option">
                                    <span>{{ $complement->name }}</span>
                                </div>
                                @if($complement->additional_price > 0)
                                <span class="text-green-600 font-semibold">
                                    +R$ {{ number_format($complement->additional_price, 2, ',', '.') }}
                                </span>
                                @endif
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Bebidas -->
                    @if($product->category->allow_drinks && $drinks->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-glass text-blue-400 mr-2"></i>
                            Bebidas
                        </h3>
                        <div class="space-y-2">
                            @foreach($drinks as $drink)
                            <label class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <div class="flex items-center">
                                    <input type="checkbox" name="drinks[]" value="{{ $drink->id }}" 
                                           data-price="{{ $drink->additional_price }}" 
                                           class="mr-3 text-red-600 variant-option">
                                    <span>{{ $drink->name }}</span>
                                </div>
                                @if($drink->additional_price > 0)
                                <span class="text-green-600 font-semibold">
                                    +R$ {{ number_format($drink->additional_price, 2, ',', '.') }}
                                </span>
                                @endif
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Observações -->
                    @if($product->category->allow_observations)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-comment text-gray-500 mr-2"></i>
                            Observações
                        </h3>
                        <textarea name="observations" rows="3" 
                                  placeholder="Alguma observação especial? (Ex: sem cebola, ponto da carne, etc.)"
                                  class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                    </div>
                    @endif

                    <!-- Quantidade -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-sort-numeric-up text-purple-500 mr-2"></i>
                            Quantidade
                        </h3>
                        <div class="flex items-center space-x-4">
                            <button type="button" onclick="changeQuantity(-1)" 
                                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 w-10 h-10 rounded-lg">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="quantity" value="1" min="1" max="10" 
                                   id="quantity" readonly
                                   class="w-16 text-center text-lg font-semibold border rounded-lg py-2">
                            <button type="button" onclick="changeQuantity(1)" 
                                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 w-10 h-10 rounded-lg">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button type="button" onclick="addToCartFromForm()" 
                                class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Adicionar ao Carrinho
                        </button>
                        
                        <a href="{{ route('home') }}" 
                           class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 px-6 rounded-lg font-semibold text-center transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Voltar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const basePrice = {{ $product->base_price }};

function updatePrice() {
    let totalPrice = basePrice;
    const quantity = parseInt(document.getElementById('quantity').value);
    
    // Somar preços dos adicionais selecionados
    document.querySelectorAll('.variant-option:checked').forEach(option => {
        totalPrice += parseFloat(option.dataset.price || 0);
    });
    
    // Multiplicar pela quantidade
    totalPrice *= quantity;
    
    // Atualizar o preço na tela
    document.getElementById('product-price').textContent = 
        totalPrice.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function changeQuantity(delta) {
    const quantityInput = document.getElementById('quantity');
    let newQuantity = parseInt(quantityInput.value) + delta;
    
    if (newQuantity >= 1 && newQuantity <= 10) {
        quantityInput.value = newQuantity;
        updatePrice();
    }
}

function addToCartFromForm() {
    const form = document.getElementById('product-form');
    const formData = new FormData(form);
    
    // Converter FormData para objeto
    const data = {};
    for (let [key, value] of formData.entries()) {
        if (data[key]) {
            if (Array.isArray(data[key])) {
                data[key].push(value);
            } else {
                data[key] = [data[key], value];
            }
        } else {
            data[key] = value;
        }
    }
    
    // Adicionar ao carrinho
    fetch('/carrinho/adicionar', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            updateCartCount();
            showCartModal();
        } else {
            alert('Erro ao adicionar produto ao carrinho.');
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao adicionar produto ao carrinho.');
    });
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Atualizar preço quando opções mudarem
    document.querySelectorAll('.variant-option').forEach(option => {
        option.addEventListener('change', updatePrice);
    });
    
    // Atualizar preço quando quantidade mudar
    document.getElementById('quantity').addEventListener('input', updatePrice);
});
</script>
@endsection

