@extends('frontend.layout')

@section('title', 'Programa de Afiliados')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Programa de Afiliados</h1>
        
        <!-- Estatísticas do Usuário -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Total de Indicações</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $user->total_referrals }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Pontos Acumulados</h3>
                <p class="text-3xl font-bold text-green-600">R$ {{ number_format($user->referral_points, 2, ',', '.') }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Ganhos Totais</h3>
                <p class="text-3xl font-bold text-purple-600">R$ {{ number_format($totalEarnings, 2, ',', '.') }}</p>
            </div>
        </div>

        <!-- Link de Indicação -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Seu Link de Indicação</h2>
            <div class="flex items-center space-x-4">
                <input 
                    type="text" 
                    value="{{ $referralLink }}" 
                    id="referralLink"
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50" 
                    readonly
                >
                <button 
                    onclick="copyToClipboard()"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                >
                    Copiar
                </button>
            </div>
            <p class="text-sm text-gray-600 mt-2">
                Compartilhe este link com seus amigos e ganhe 5% de comissão em cada pedido entregue!
            </p>
        </div>

        <!-- Como Funciona -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Como Funciona</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-blue-600">1</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Compartilhe</h3>
                    <p class="text-gray-600">Envie seu link de indicação para amigos e familiares</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-green-600">2</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Eles Pedem</h3>
                    <p class="text-gray-600">Seus indicados fazem pedidos usando seu link</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-purple-600">3</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Você Ganha</h3>
                    <p class="text-gray-600">Receba 5% de comissão em cada pedido entregue</p>
                </div>
            </div>
        </div>

        <!-- Lista de Indicados -->
        @if($referrals->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Seus Indicados</h2>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 text-left">Nome</th>
                            <th class="px-4 py-2 text-left">Data de Cadastro</th>
                            <th class="px-4 py-2 text-left">Pedidos Entregues</th>
                            <th class="px-4 py-2 text-left">Comissão Gerada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referrals as $referral)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $referral->name }}</td>
                            <td class="px-4 py-2">{{ $referral->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">{{ $referral->orders->count() }}</td>
                            <td class="px-4 py-2">R$ {{ number_format($referral->orders->sum('total_price') * 0.05, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Botão para Ranking -->
        <div class="text-center mt-8">
            <a href="{{ route('affiliate.ranking') }}" class="inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all">
                Ver Ranking de Afiliados
            </a>
        </div>
    </div>
</div>

<script>
function copyToClipboard() {
    const linkInput = document.getElementById('referralLink');
    linkInput.select();
    linkInput.setSelectionRange(0, 99999);
    document.execCommand('copy');
    
    // Feedback visual
    const button = event.target;
    const originalText = button.textContent;
    button.textContent = 'Copiado!';
    button.classList.add('bg-green-600');
    button.classList.remove('bg-blue-600');
    
    setTimeout(() => {
        button.textContent = originalText;
        button.classList.remove('bg-green-600');
        button.classList.add('bg-blue-600');
    }, 2000);
}
</script>
@endsection

