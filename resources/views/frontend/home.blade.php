@extends('frontend.layout')

@section('title', 'Início - ' . ($settings->site_name ?? 'Lanchonete'))

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg p-6 mb-8 text-center">
    <h1 class="text-2xl md:text-3xl font-bold mb-2">
        Bem-vindo à {{ $settings->site_name ?? 'Lanchonete' }}!
    </h1>
    <p class="text-red-100 mb-4">
        Os melhores lanches da cidade, entregues na sua casa!
    </p>
    
    @if($settings && $settings->show_opening_hours_warning && $settings->opening_hours)
    <div class="bg-yellow-500 text-yellow-900 px-4 py-2 rounded-lg inline-block">
        <i class="fas fa-clock mr-2"></i>
        Horário: {{ $settings->opening_hours }}
    </div>
    @endif
</div>

<!-- Categorias e Produtos -->
@foreach($categories as $category)
<div class="mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-utensils mr-2 text-red-600"></i>
        {{ $category->name }}
    </h2>
    
    @if($category->products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($category->products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            @if($product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                 class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <i class="fas fa-image text-gray-400 text-3xl"></i>
            </div>
            @endif
            
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-semibold text-gray-800 text-lg">{{ $product->name }}</h3>
                    @if($product->promotion)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                        PROMOÇÃO
                    </span>
                    @endif
                </div>
                
                @if($product->description)
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>
                @endif
                
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold text-red-600">
                        R$ {{ number_format($product->base_price, 2, ',', '.') }}
                    </span>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('product.show', $product->id) }}" 
                           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Ver
                        </a>
                        
                        <button onclick="quickAddToCart({{ $product->id }})" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                            <i class="fas fa-plus mr-1"></i>
                            Adicionar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-8 text-gray-500">
        <i class="fas fa-utensils text-4xl mb-4"></i>
        <p>Nenhum produto disponível nesta categoria.</p>
    </div>
    @endif
</div>
@endforeach

@if($categories->count() == 0)
<div class="text-center py-12">
    <i class="fas fa-store text-6xl text-gray-300 mb-4"></i>
    <h2 class="text-2xl font-bold text-gray-600 mb-2">Em breve!</h2>
    <p class="text-gray-500">Estamos preparando nosso cardápio para você.</p>
</div>
@endif

<!-- Floating WhatsApp Button -->
@if($settings && $settings->whatsapp_phone)
<a href="https://wa.me/{{ $settings->whatsapp_phone }}" target="_blank"
   class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg transition-colors z-40">
    <i class="fab fa-whatsapp text-2xl"></i>
</a>
@endif
@endsection

@section('scripts')
<script>
function quickAddToCart(productId) {
    // Para adição rápida, vamos direto para a página do produto
    window.location.href = `/produto/${productId}`;
}
</script>
@endsection

