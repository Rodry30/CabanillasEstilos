@extends('layouts.app')

@section('title', $product['name'] . ' - Cabanillas Estilos')

@section('contenido')
    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-4 border-b">
        <div class="container mx-auto px-4">
            <nav class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ url('/') }}" class="hover:text-amber-600 transition-colors">Inicio</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ url('/muebleSala') }}"
                    class="hover:text-amber-600 transition-colors">{{ $product['category'] }}</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">{{ $product['name'] }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                <!-- Product Image -->
                <div class="space-y-4">
                    <div class="bg-gray-100 rounded-2xl overflow-hidden aspect-square flex items-center justify-center p-8">
                        <img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['name'] }}"
                            class="w-full h-full object-cover rounded-xl hover:scale-105 transition-transform duration-500">
                    </div>

                    @if(count($product['images']) > 1)
                        <!-- Image Gallery Thumbnails -->
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($product['images'] as $image)
                                <div
                                    class="bg-gray-100 rounded-lg overflow-hidden aspect-square cursor-pointer hover:ring-2 hover:ring-amber-500 transition-all">
                                    <img src="{{ asset('images/' . $image) }}" alt="{{ $product['name'] }}"
                                        class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Product Information -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $product['name'] }}</h1>
                        <p class="text-gray-600">{{ $product['category'] }}</p>
                    </div>

                    <div class="border-t border-b border-gray-200 py-4">
                        <p class="text-4xl font-bold text-amber-600">{{ $product['price_formatted'] }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Descripción</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product['long_description'] }}</p>
                    </div>

                    <!-- Features -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Características</h3>
                        <ul class="space-y-2">
                            @foreach($product['features'] as $feature)
                                <li class="flex items-start space-x-2">
                                    <i class="fas fa-check-circle text-amber-600 mt-1"></i>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Specifications -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Especificaciones</h3>
                        <div class="bg-gray-50 rounded-xl p-6 space-y-3">
                            @foreach($product['specifications'] as $key => $value)
                                <div
                                    class="flex justify-between items-center border-b border-gray-200 pb-2 last:border-0 last:pb-0">
                                    <span class="text-gray-600 font-medium">{{ $key }}</span>
                                    <span class="text-gray-800">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3 pt-4">
                        <a href="https://wa.me/51977945707?text=Hola,%20me%20interesa%20el%20{{ urlencode($product['name']) }}%20-%20{{ $product['price_formatted'] }}"
                            target="_blank"
                            class="w-full flex items-center justify-center space-x-3 bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:shadow-xl hover:scale-105">
                            <i class="fab fa-whatsapp text-2xl"></i>
                            <span>Consultar por WhatsApp</span>
                        </a>

                        <button onclick="window.history.back()"
                            class="w-full flex items-center justify-center space-x-2 bg-gray-100 hover:bg-gray-200 text-gray-800 px-8 py-4 rounded-full font-semibold transition-all duration-300">
                            <i class="fas fa-arrow-left"></i>
                            <span>Volver</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if(count($relatedProducts) > 0)
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
                    Productos <span class="text-amber-600">Relacionados</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedProducts as $relatedProduct)
                        <a href="{{ url('/producto/' . $relatedProduct['slug']) }}"
                            class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal">
                            <div class="product-image relative h-64 overflow-hidden group">
                                <img src="{{ asset('images/' . $relatedProduct['image']) }}" alt="{{ $relatedProduct['name'] }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div
                                    class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                        Ver Detalles
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold mb-2 text-gray-800">{{ $relatedProduct['name'] }}</h3>
                                <p class="text-gray-600 text-sm mb-4">{{ $relatedProduct['description'] }}</p>
                                <p class="text-2xl font-bold text-amber-600">{{ $relatedProduct['price_formatted'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection