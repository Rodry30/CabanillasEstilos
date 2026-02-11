<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CabanillasEstilos | Catálogo de Muebles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

@extends('layouts.header')
@section('contenido')

<body class="bg-gray-50 font-sans text-gray-900">
    <main class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-8">
            <x-filtro-productos />
            

            <section class="w-full md:w-3/4">
                <div class="flex justify-between items-center mb-8">
                    <p class="text-sm text-gray-500 text-sm">Mostrando 6 productos</p>
                    <select class="border-none bg-transparent text-sm font-medium focus:ring-0">
                        <option>Ordenar por: Posición</option>
                        <option>Precio: Menor a Mayor</option>
                        <option>Nuevos ingresos</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <div class="group cursor-pointer">
                        <div class="relative bg-white aspect-square mb-4 overflow-hidden border border-gray-100 flex items-center justify-center p-6">
                            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=500" alt="Sofá" class="object-contain group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-bold px-2 py-1 uppercase">-15% OFF</span>
                        </div>
                        <h3 class="font-medium text-gray-800 group-hover:text-amber-600">Sofá Berlín - 3 Cuerpos</h3>
                        <p class="text-sm text-gray-500 mb-1">Tela: Terciopelo Gris</p>
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-lg">S/ 1,850.00</span>
                            <span class="text-sm text-gray-400 line-through">S/ 2,100.00</span>
                        </div>
                    </div>

                    <div class="group cursor-pointer">
                        <div class="relative bg-white aspect-square mb-4 overflow-hidden border border-gray-100 flex items-center justify-center p-6">
                            <img src="https://images.unsplash.com/photo-1567016432779-094069958ad5?auto=format&fit=crop&q=80&w=500" alt="Silla" class="object-contain group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <h3 class="font-medium text-gray-800 group-hover:text-amber-600">Sillón Nórdico Valencia</h3>
                        <p class="text-sm text-gray-500 mb-1">Tela: Lino Crudo</p>
                        <p class="font-bold text-lg">S/ 750.00</p>
                    </div>

                    <div class="group cursor-pointer">
                        <div class="relative bg-white aspect-square mb-4 overflow-hidden border border-gray-100 flex items-center justify-center p-6">
                            <img src="https://images.unsplash.com/photo-1540574163026-643ea20ade25?auto=format&fit=crop&q=80&w=500" alt="Mueble" class="object-contain group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-4 left-4 bg-black text-white text-[10px] font-bold px-2 py-1 uppercase">Nuevo</span>
                        </div>
                        <h3 class="font-medium text-gray-800 group-hover:text-amber-600">Sofá Modular "Cabanillas"</h3>
                        <p class="text-sm text-gray-500 mb-1">Personalizable en 12 colores</p>
                        <p class="font-bold text-lg text-amber-700 underline underline-offset-4">Consultar Precio</p>
                    </div>

                    </div>
            </section>
        </div>
    </main>

    <a href="https://wa.me/51900000000?text=Hola%20CabanillasEstilos,%20deseo%20cotizar%20un%20mueble" 
       target="_blank"
       class="fixed bottom-8 right-8 bg-[#25D366] text-white w-14 h-14 rounded-full flex items-center justify-center text-2xl shadow-2xl hover:scale-110 transition-transform z-50">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

</body>
@endsection
</html>