<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
</head>
<body>
<header class="bg-white border-b sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">Cabanillas<span class="text-amber-600">Estilos</span></h1>
            <div class="hidden md:flex space-x-8 font-medium text-sm uppercase">
                <a href="#" class="hover:text-amber-600">Inicio</a>
                <a href="#" class="text-amber-600 border-b-2 border-amber-600">Muebles de Sala</a>
                <a href="#" class="hover:text-amber-600">Sillas</a>
                <a href="#" class="hover:text-amber-600">Sillones</a>
                <a href="#" class="hover:text-amber-600">Contacto</a>
            </div>
            <div class="flex items-center space-x-4">
                <i class="fa-solid fa-magnifying-glass text-lg cursor-pointer"></i>
            </div>
        </div>
    </header>

@yield('contenido')
</body>
</html>