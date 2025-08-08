@extends('frontend.layout')

@section('title', 'Ranking de Afiliados')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Ranking de Afiliados</h1>
        
        <!-- Descrição -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold mb-2">Disputa de Afiliados</h2>
            <p class="text-blue-100">Veja quem são os melhores afiliados do mês e compete para estar no topo!</p>
        </div>

        <!-- Ranking -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Top 10 Afiliados</h3>
            </div>
            
            @if($topReferrers->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($topReferrers as $index => $referrer)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <div class="flex items-center space-x-4">
                        <!-- Posição -->
                        <div class="flex-shrink-0">
                            @if($index === 0)
                                <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">🥇</span>
                                </div>
                            @elseif($index === 1)
                                <div class="w-10 h-10 bg-gray-400 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">🥈</span>
                                </div>
                            @elseif($index === 2)
                                <div class="w-10 h-10 bg-orange-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">🥉</span>
                                </div>
                            @else
                                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                    <span class="text-gray-700 font-bold">{{ $index + 1 }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Informações do Afiliado -->
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $referrer->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $referrer->total_referrals }} indicações</p>
                        </div>
                    </div>
                    
                    <!-- Estatísticas -->
                    <div class="text-right">
                        <p class="font-semibold text-green-600">R$ {{ number_format($referrer->total_earnings, 2, ',', '.') }}</p>
                        <p class="text-sm text-gray-600">em comissões</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-600">Nenhum afiliado encontrado ainda.</p>
                <p class="text-sm text-gray-500 mt-2">Seja o primeiro a aparecer no ranking!</p>
            </div>
            @endif
        </div>

        <!-- Prêmios e Incentivos -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <div class="text-4xl mb-2">🥇</div>
                <h3 class="font-semibold text-yellow-800 mb-2">1º Lugar</h3>
                <p class="text-yellow-700">Bônus de R$ 100 + Certificado</p>
            </div>
            
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
                <div class="text-4xl mb-2">🥈</div>
                <h3 class="font-semibold text-gray-800 mb-2">2º Lugar</h3>
                <p class="text-gray-700">Bônus de R$ 50 + Certificado</p>
            </div>
            
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-6 text-center">
                <div class="text-4xl mb-2">🥉</div>
                <h3 class="font-semibold text-orange-800 mb-2">3º Lugar</h3>
                <p class="text-orange-700">Bônus de R$ 25 + Certificado</p>
            </div>
        </div>

        <!-- Botões de Ação -->
        <div class="text-center mt-8 space-x-4">
            <a href="{{ route('affiliate.index') }}" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Minha Área de Afiliado
            </a>
            
            @guest
            <a href="{{ route('register') }}" class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                Começar a Indicar
            </a>
            @endguest
        </div>
    </div>
</div>
@endsection

