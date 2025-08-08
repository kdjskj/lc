<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lanchonete Delivery')</title>
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --color-primary: {{ $settings->site_colors["primary"] ?? "#EF4444" }};
            --color-secondary: {{ $settings->site_colors["secondary"] ?? "#F59E0B" }};
            --color-accent: {{ $settings->site_colors["accent"] ?? "#10B981" }};
        }
        .bg-primary { background-color: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .hover\:bg-primary-dark:hover { background-color: color-mix(in srgb, var(--color-primary) 90%, black); }
        .bg-secondary { background-color: var(--color-secondary); }
        .text-secondary { color: var(--color-secondary); }
        .bg-accent { background-color: var(--color-accent); }
        .text-accent { color: var(--color-accent); }

        .cart-count {
            animation: bounce 0.3s ease-in-out;
        }
        @keyframes bounce {
            0%, 20%, 60%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            80% { transform: translateY(-5px); }
        }
        
        /* Esconder barra de rolagem mas manter funcionalidade */
        .scrollbar-hide {
            -ms-overflow-style: none;  /* Internet Explorer 10+ */
            scrollbar-width: none;  /* Firefox */
        }
        .scrollbar-hide::-webkit-scrollbar { 
            display: none;  /* Safari and Chrome */
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-primary text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="{{ route("home") }}" class="text-xl font-bold flex items-center">
                        @if($settings->site_logo)
                            <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name ?? 'Lanchonete' }}" class="h-8 mr-2">
                        @else
                            <i class="fas fa-hamburger mr-2"></i>
                        @endif
                        {{ $settings->site_name ?? 'Lanchonete' }}
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Carrinho -->
                    <a href="{{ route('cart.index') }}" class="relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-secondary text-primary text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center cart-count">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                    
                    <!-- WhatsApp -->
                    @if(isset($settings) && $settings->whatsapp_phone)
                    <a href="https://wa.me/{{ $settings->whatsapp_phone }}" target="_blank" class="text-green-400 hover:text-green-300">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4">
                <h3 class="text-lg font-semibold mb-2">{{ $settings->site_name ?? 'Lanchonete' }}</h3>
                @if(isset($settings) && $settings->business_hours)
                <p class="text-gray-300">
                    <i class="fas fa-clock mr-2"></i>
                    @php
                        $today = strtolower(date('l'));
                        $businessHoursToday = $settings->business_hours[$today] ?? null;
                    @endphp

                    @if($businessHoursToday && $businessHoursToday['enabled'])
                        Aberto hoje das {{ $businessHoursToday['open'] }} às {{ $businessHoursToday['close'] }}
                    @else
                        Fechado hoje
                    @endif
                </p>
                @endif
            </div>
            
            @if(isset($settings) && $settings->whatsapp_phone)
            <div class="mb-4">
                <a href="https://wa.me/{{ $settings->whatsapp_phone }}" target="_blank" 
                   class="inline-flex items-center bg-primary hover:bg-primary-dark px-6 py-3 rounded-lg transition-colors">
                    <i class="fab fa-whatsapp mr-2"></i>
                    Fazer Pedido pelo WhatsApp
                </a>
            </div>
            @endif
            
            <p class="text-gray-400 text-sm">
                © {{ date('Y') }} {{ $settings->site_name ?? 'Lanchonete' }}. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <!-- Modal do Carrinho -->
    <div id="cartModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 transform transition-all">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-accent-light mb-4">
                    <i class="fas fa-check text-accent text-xl"></i>
                </div>
                
                <h3 class="text-lg font-medium text-gray-900 mb-2">
                    Produto Adicionado!
                </h3>
                
                <p class="text-sm text-gray-500 mb-6">
                    Você tem itens no seu carrinho
                </p>
                
                <div class="flex space-x-3">
                    <button onclick="continueShopping()" 
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition-colors">
                        Continuar Comprando
                    </button>
                    
                    <button onclick="goToCheckout()" 
                            class="flex-1 bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg transition-colors">
                        Finalizar Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Enable Pusher logging - don't include this in production
        // Pusher.logToConsole = true;

        var pusher = new Pusher("{{ env("PUSHER_APP_KEY") }}", {
            cluster: "{{ env("PUSHER_APP_CLUSTER") }}"
        });

        var channel = pusher.subscribe("new-order");
        channel.bind("order.created", function(data) {
            // Tocar áudio de notificação
            var audio = new Audio("/audio/new_order.mp3"); // Supondo que o áudio esteja em public/audio
            audio.play();

            // Exibir notificação visual
            alert("Novo Pedido Recebido! Pedido #" + data.order.id + " de " + data.order.customer_name);

            // Atualizar contador do carrinho (se aplicável, ou um contador de pedidos)
            // updateCartCount(); // Pode ser adaptado para um contador de pedidos
        });

        // Função para atualizar contador do carrinho
        function updateCartCount() {
            fetch("/carrinho/count")
                .then(response => response.json())
                .then(data => {
                    document.getElementById("cart-count").textContent = data.count;
                    document.getElementById("cart-count").classList.add("cart-count");
                    setTimeout(() => {
                        document.getElementById("cart-count").classList.remove("cart-count");
                    }, 300);
                });
        }

        // Função para adicionar ao carrinho
        function addToCart(productId, formData) {
            fetch("/carrinho/adicionar", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").getAttribute("content")
                },
                body: JSON.stringify({
                    product_id: productId,
                    ...formData
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount();
                    showCartModal();
                } else {
                    alert("Erro ao adicionar produto ao carrinho.");
                }
            });
        }

        // Função para mostrar modal do carrinho
        function showCartModal() {
            const modal = document.getElementById("cartModal");
            modal.classList.remove("hidden");
            modal.classList.add("flex");
        }

        // Função para fechar modal do carrinho
        function closeCartModal() {
            const modal = document.getElementById("cartModal");
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        }

        // Função para finalizar pedido
        function goToCheckout() {
            window.location.href = "/carrinho";
        }

        // Função para continuar comprando
        function continueShopping() {
            closeCartModal();
        }
    </script>
    
    @yield('scripts')
</body>
</html>

