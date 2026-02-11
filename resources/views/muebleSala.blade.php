@extends('layouts.app')

@section('title', 'Muebles de Sala - Cabanillas Estilos')

@section('contenido')
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold text-center mb-4 text-gray-800">
                Muebles de <span class="text-amber-600">Sala</span>
            </h1>
            <p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">
                Descubre nuestra colección exclusiva de muebles de sala. Diseños únicos que combinan elegancia, comodidad y
                calidad.
            </p>

            <!-- Filtros y ordenamiento -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <p class="text-sm text-gray-500">Mostrando 6 productos</p>
                <select
                    class="border border-gray-300 rounded-lg px-4 py-2 text-sm font-medium focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    <option>Ordenar por: Posición</option>
                    <option>Precio: Menor a Mayor</option>
                    <option>Precio: Mayor a Menor</option>
                    <option>Nuevos ingresos</option>
                </select>
            </div>

            <!-- Grid de productos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Producto 1: Sofá Acero Acanalado -->
                <a href="{{ url('/producto/sofa-acero-acanalado') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/aceroAcanalado.jpg') }}" alt="Sofá Acero Acanalado"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Acero Acanalado</h3>
                        <p class="text-gray-600 text-sm mb-4">Diseño moderno con acabados acanalados de alta calidad</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 2,000.00</p>
                    </div>
                </a>

                <!-- Producto 2: Sofá Chesterfield -->
                <a href="{{ url('/producto/sofa-chesterfield-seccional') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/chester.jpg') }}" alt="Sofá Chesterfield"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Chesterfield Seccional</h3>
                        <p class="text-gray-600 text-sm mb-4">Diseño británico único con toques de modernidad</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 3,000.00</p>
                    </div>
                </a>

                <!-- Producto 3: Sofá Curvo -->
                <a href="{{ url('/producto/sofa-curvo') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/curvo.jpg') }}" alt="Sofá Curvo"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Curvo</h3>
                        <p class="text-gray-600 text-sm mb-4">Ideal para espacios al aire libre</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 2,500.00</p>
                    </div>
                </a>

                <!-- Producto 4: Sofá Lineal Capitoneado -->
                <a href="{{ url('/producto/sofa-lineal-capitoneado') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/linealCapMarfil.jpg') }}" alt="Sofá Lineal Capitoneado"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Lineal Capitoneado</h3>
                        <p class="text-gray-600 text-sm mb-4">Combina elegancia y comodidad, estilo clásico con toques
                            modernos</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 2,500.00</p>
                    </div>
                </a>

                <!-- Producto 5: Sofá Picoloro -->
                <a href="{{ url('/producto/sofa-picoloro') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/picoloro.jpg') }}" alt="Sofá Picoloro"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Picoloro</h3>
                        <p class="text-gray-600 text-sm mb-4">Mueble sencillo diseñado para espacios clásicos, gran
                            comodidad y estilo</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 1,800.00</p>
                    </div>
                </a>

                <!-- Producto 6: Abanico Vintage -->
                <a href="{{ url('/producto/abanico-vintage') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/abanico.jpg') }}" alt="Abanico Vintage"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div
                            class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Abanico Vintage</h3>
                        <p class="text-gray-600 text-sm mb-4">Diseño acanalado con estilo fino y de excelente calidad</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 1,800.00</p>
                    </div>
                </a>

            </div>

            <!-- Call to Action -->
            <div class="mt-16 text-center bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8">
                <h3 class="text-2xl font-bold mb-4 text-gray-800">¿Quieres un modelo personalizado?</h3>
                <p class="text-gray-600 mb-6">Contáctanos y te ayudaremos a encontrar el mueble perfecto para tu hogar</p>
                <a href="https://wa.me/51977945707?text=Hola,%20necesito%20ayuda%20para%20elegir%20un%20mueble"
                    class="inline-flex items-center space-x-3 bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:shadow-xl hover:scale-105"
                    target="_blank">
                    <i class="fab fa-whatsapp text-2xl"></i>
                    <span>Consultar por WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection