@extends('layouts.app')

@section('title', 'Inicio - Cabanillas Estilos')

@section('contenido')
    <!-- Hero Carousel Section -->
    <section id="inicio" class="relative">
        <div class="carousel-container relative w-full h-[500px] md:h-[600px] overflow-hidden">
            <div class="carousel relative w-full h-full">
                <!-- Slide 1 - REEMPLAZA LA RUTA DE LA IMAGEN -->
                <div class="carousel-slide active absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('images/chester.jpg') }}" alt="Producto Destacado 1"
                        class="w-full h-full object-cover brightness-75">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div
                        class="carousel-caption absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center z-10 w-11/12 max-w-4xl">
                        <h2 class="text-4xl md:text-6xl font-bold mb-4 text-white drop-shadow-lg fade-in-up">
                            Sofá Chesterfield
                        </h2>
                        <p class="text-lg md:text-xl text-gray-200 mb-6 drop-shadow-md fade-in-up delay-1">
                            Descripción del producto destacado
                        </p>
                        <a href={{ url('/producto/sofa-chesterfield-seccional') }}
                            class="inline-block bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white px-8 py-3 rounded-full font-semibold text-lg transition-all duration-300 hover:shadow-xl hover:scale-105 fade-in-up delay-2"
                            target="_blank">
                            ver detalle
                        </a>
                    </div>
                </div>

                <!-- Slide 2 - REEMPLAZA LA RUTA DE LA IMAGEN -->
                <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('images/curvo.jpg') }}" alt="Producto Destacado 2"
                        class="w-full h-full object-cover brightness-75">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div
                        class="carousel-caption absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center z-10 w-11/12 max-w-4xl">
                        <h2 class="text-4xl md:text-6xl font-bold mb-4 text-white drop-shadow-lg fade-in-up">
                            Sofá Curvo
                        </h2>
                        <p class="text-lg md:text-xl text-gray-200 mb-6 drop-shadow-md fade-in-up delay-1">
                            Descripción del producto destacado
                        </p>
                        <a href={{ url('/producto/sofa-curvo') }}
                            class="inline-block bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white px-8 py-3 rounded-full font-semibold text-lg transition-all duration-300 hover:shadow-xl hover:scale-105 fade-in-up delay-2"
                            target="_blank">
                            ver detalles
                        </a>
                    </div>
                </div>

                <!-- Slide 3 - REEMPLAZA LA RUTA DE LA IMAGEN -->
                <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
                    <img src="{{ asset('images/abanico.jpg') }}" alt="Producto Destacado 3"
                        class="w-full h-full object-cover brightness-75">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div
                        class="carousel-caption absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center z-10 w-11/12 max-w-4xl">
                        <h2 class="text-4xl md:text-6xl font-bold mb-4 text-white drop-shadow-lg fade-in-up">
                            Abanico Vintage
                        </h2>
                        <p class="text-lg md:text-xl text-gray-200 mb-6 drop-shadow-md fade-in-up delay-1">
                            Descripción del producto destacado
                        </p>
                        <a href="{{ url('/producto/abanico-vintage') }}"
                            class="inline-block bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white px-8 py-3 rounded-full font-semibold text-lg transition-all duration-300 hover:shadow-xl hover:scale-105 fade-in-up delay-2"
                            target="_blank">
                            ver detalles
                        </a>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <button onclick="changeSlide(-1)"
                class="carousel-control prev absolute top-1/2 left-4 transform -translate-y-1/2 bg-white/20 backdrop-blur-md border border-white/30 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-white/30 transition-all duration-300 z-20">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button onclick="changeSlide(1)"
                class="carousel-control next absolute top-1/2 right-4 transform -translate-y-1/2 bg-white/20 backdrop-blur-md border border-white/30 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-white/30 transition-all duration-300 z-20">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Carousel Indicators -->
            <div class="carousel-indicators absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
                <span onclick="goToSlide(0)"
                    class="indicator w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all duration-300 hover:bg-white"></span>
                <span onclick="goToSlide(1)"
                    class="indicator w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all duration-300 hover:bg-white"></span>
                <span onclick="goToSlide(2)"
                    class="indicator w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all duration-300 hover:bg-white"></span>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="productos" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 scroll-reveal">
                Nuestros <span class="text-amber-600">Productos</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Producto 1 -->
                <a href="{{ url('/producto/sofa-acero-acanalado') }}"
                    class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal block">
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

                <!-- Producto 2 -->
                <a href="{{ url('/producto/sofa-chesterfield-seccional') }}" class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/chester.jpg') }}" alt="Sofá Chesterfield" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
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

                <!-- Producto 3 -->
                <a href="{{ url('/producto/sofa-curvo') }}" class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/curvo.jpg') }}" alt="Sofá Curvo" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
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

                <!-- Producto 4 -->
                <a href="{{ url('/producto/sofa-lineal-capitoneado') }}" class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/linealCapMarfil.jpg') }}" alt="Sofá Lineal Capitoneado" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Lineal Capitoneado</h3>
                        <p class="text-gray-600 text-sm mb-4">Combina elegancia y comodidad, estilo clásico con toques modernos</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 2,500.00</p>
                    </div>
                </a>

                <!-- Producto 5 -->
                <a href="{{ url('/producto/sofa-picoloro') }}" class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/picoloro.jpg') }}" alt="Sofá Picoloro" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white text-amber-600 px-6 py-3 rounded-full font-semibold">
                                Ver Detalles
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sofá Picoloro</h3>
                        <p class="text-gray-600 text-sm mb-4">Mueble sencillo diseñado para espacios clásicos, gran comodidad y estilo</p>
                        <p class="text-2xl font-bold text-amber-600">S/. 1,800.00</p>
                    </div>
                </a>

                <!-- Producto 6 -->
                <a href="{{ url('/producto/abanico-vintage') }}" class="product-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 scroll-reveal block">
                    <div class="product-image relative h-64 overflow-hidden group">
                        <img src="{{ asset('images/abanico.jpg') }}" alt="Abanico Vintage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="product-overlay absolute inset-0 bg-amber-600/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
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
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="py-16 bg-gradient-to-br from-amber-50 to-orange-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-6 text-gray-800 scroll-reveal">
                ¿Tienes alguna <span class="text-amber-600">Consulta?</span>
            </h2>
            <p class="text-lg text-gray-600 mb-8 scroll-reveal">
                Estamos aquí para ayudarte. Contáctanos por WhatsApp.
            </p>
            <a href="https://wa.me/51977945707?text=Hola,%20tengo%20una%20consulta"
                class="inline-flex items-center space-x-3 bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:shadow-xl hover:scale-105 scroll-reveal"
                target="_blank">
                <i class="fab fa-whatsapp text-3xl"></i>
                <span>Escríbenos por WhatsApp</span>
            </a>
        </div>
    </section>
@endsection