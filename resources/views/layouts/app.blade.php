<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cabanillas Estilos - Muebles de Calidad')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef9ee',
                            100: '#fef3d6',
                            200: '#fce4ac',
                            300: '#f9cf77',
                            400: '#f6b040',
                            500: '#f39520',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @yield('styles')
</head>

<body class="font-sans antialiased bg-gray-50">

    <!-- Header -->
    <header class="bg-white border-b sticky top-0 z-50 shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">
                Cabanillas<span class="text-amber-600">Estilos</span>
            </h1>

            <nav class="hidden md:flex space-x-8 font-medium text-sm uppercase">
                <a href="{{ url('/') }}"
                    class="hover:text-amber-600 transition-colors {{ Request::is('/') ? 'text-amber-600 border-b-2 border-amber-600' : '' }}">
                    Inicio
                </a>
                <a href="{{ url('/muebleSala') }}" class="hover:text-amber-600 transition-colors">
                    Muebles de sala
                </a>
                <a href="{{ url('/sillones') }}" class="hover:text-amber-600 transition-colors">
                    Sillones
                </a>
                <a href="{{ url('/sillas') }}" class="hover:text-amber-600 transition-colors">
                    Sillas de comedor
                </a>
                <a href="{{ url('/contacto') }}" class="hover:text-amber-600 transition-colors">
                    contáctanos
                </a>
            </nav>

            <div class="flex items-center space-x-4">
                <!-- WhatsApp Button -->
                <a href="https://wa.me/51977945707?text=Hola,%20estoy%20interesado%20en%20sus%20productos"
                    target="_blank"
                    class="hidden md:flex items-center space-x-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-full transition-all duration-300 hover:shadow-lg">
                    <i class="fab fa-whatsapp text-lg"></i>
                    <span class="text-sm font-medium">Contactar</span>
                </a>

                <!-- Mobile WhatsApp Icon -->
                <a href="https://wa.me/51977945707?text=Hola,%20estoy%20interesado%20en%20sus%20productos"
                    target="_blank" class="md:hidden text-green-500 text-2xl">
                    <i class="fab fa-whatsapp"></i>
                </a>

                <!-- Search Icon -->
                <i id="searchIcon"
                    class="fa-solid fa-magnifying-glass text-lg cursor-pointer hover:text-amber-600 transition-colors"></i>
            </div>
        </div>
    </header>

    <!-- Search Modal -->
    <div id="searchModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="container mx-auto px-4 pt-24">
            <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-transform duration-300 scale-95"
                id="searchModalContent">
                <!-- Search Header -->
                <div class="p-6 border-b border-gray-200 flex items-center space-x-4">
                    <i class="fa-solid fa-magnifying-glass text-amber-600 text-xl"></i>
                    <input type="text" id="searchInput" placeholder="Buscar productos por nombre..."
                        class="flex-1 text-lg outline-none" autocomplete="off">
                    <button id="closeSearch" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fa-solid fa-xmark text-2xl"></i>
                    </button>
                </div>

                <!-- Search Results -->
                <div id="searchResults" class="max-h-96 overflow-y-auto p-6">
                    <p class="text-gray-400 text-center py-8">Escribe para buscar productos...</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Main Content -->
    <main>
        @yield('contenido')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        Cabanillas<span class="text-amber-500">Estilos</span>
                    </h3>
                    <p class="text-gray-400 text-sm">
                        Muebles de calidad para tu hogar. Encuentra el estilo perfecto para cada espacio.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ url('/') }}"
                                class="text-gray-400 hover:text-amber-500 transition-colors">Inicio</a></li>
                        <li><a href="{{ url('/muebleSala') }}"
                                class="text-gray-400 hover:text-amber-500 transition-colors">Productos</a></li>
                        <li><a href="{{ url('/contacto') }}"
                                class="text-gray-400 hover:text-amber-500 transition-colors">Contacto</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li class="flex items-center space-x-2">
                            <i class="fab fa-whatsapp text-green-500"></i>
                            <a href="https://wa.me/51977945707">+51 977 945 707</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:info@cabanillasestilos.com">info@cabanillasestilos.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-400">
                <p>&copy; 2026 Cabanillas Estilos. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('js/script.js') }}"></script>
    @yield('scripts')
</body>

</html>