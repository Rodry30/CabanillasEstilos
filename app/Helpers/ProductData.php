<?php

namespace App\Helpers;

class ProductData
{
    public static function all()
    {
        return [
            [
                'slug' => 'sofa-acero-acanalado',
                'name' => 'Sofá Acero Acanalado',
                'description' => 'Diseño moderno con acabados acanalados de alta calidad',
                'long_description' => 'Este sofá de diseño contemporáneo presenta un elegante acabado acanalado que aporta textura y sofisticación a cualquier espacio. Fabricado con materiales de primera calidad, combina estilo y durabilidad para crear una pieza única que transformará tu sala de estar.',
                'price' => 2000.00,
                'price_formatted' => 'S/. 2,000.00',
                'image' => 'aceroAcanalado.jpg',
                'images' => ['aceroAcanalado.jpg'],
                'category' => 'Muebles de Sala',
                'specifications' => [
                    'Material' => 'Tela premium acanalada',
                    'Dimensiones' => '200cm x 90cm x 85cm',
                    'Capacidad' => '3 personas',
                    'Color' => 'Gris acero',
                    'Garantía' => '2 años'
                ],
                'features' => [
                    'Diseño moderno y elegante',
                    'Acabado acanalado de alta calidad',
                    'Estructura resistente',
                    'Cojines de alta densidad',
                    'Fácil mantenimiento'
                ]
            ],
            [
                'slug' => 'sofa-chesterfield-seccional',
                'name' => 'Sofá Chesterfield Seccional',
                'description' => 'Diseño británico único con toques de modernidad',
                'long_description' => 'El icónico diseño Chesterfield reimaginado en una versión seccional moderna. Con sus característicos botones capitoneados y brazos enrollados, este sofá combina la elegancia clásica británica con la funcionalidad contemporánea, perfecto para espacios amplios.',
                'price' => 3000.00,
                'price_formatted' => 'S/. 3,000.00',
                'image' => 'chester.jpg',
                'images' => ['chester.jpg'],
                'category' => 'Muebles de Sala',
                'specifications' => [
                    'Material' => 'Cuero sintético premium',
                    'Dimensiones' => '280cm x 180cm x 90cm',
                    'Capacidad' => '5-6 personas',
                    'Color' => 'Marrón chocolate',
                    'Garantía' => '3 años'
                ],
                'features' => [
                    'Diseño Chesterfield clásico',
                    'Configuración seccional',
                    'Botones capitoneados',
                    'Brazos enrollados tradicionales',
                    'Patas de madera maciza'
                ]
            ],
            [
                'slug' => 'sofa-curvo',
                'name' => 'Sofá Curvo',
                'description' => 'Ideal para espacios al aire libre',
                'long_description' => 'Un diseño innovador con forma curva que crea un punto focal impresionante en cualquier espacio. Su silueta orgánica invita a la conversación y al confort, siendo perfecto tanto para interiores modernos como para terrazas y jardines.',
                'price' => 2500.00,
                'price_formatted' => 'S/. 2,500.00',
                'image' => 'curvo.jpg',
                'images' => ['curvo.jpg'],
                'category' => 'Muebles de Sala',
                'specifications' => [
                    'Material' => 'Tela resistente al agua',
                    'Dimensiones' => '240cm x 100cm x 75cm',
                    'Capacidad' => '4 personas',
                    'Color' => 'Beige arena',
                    'Garantía' => '2 años'
                ],
                'features' => [
                    'Diseño curvo único',
                    'Resistente a la intemperie',
                    'Cojines extraíbles',
                    'Base reforzada',
                    'Ideal para exteriores'
                ]
            ],
            [
                'slug' => 'sofa-lineal-capitoneado',
                'name' => 'Sofá Lineal Capitoneado',
                'description' => 'Combina elegancia y comodidad, estilo clásico con toques modernos',
                'long_description' => 'Este sofá lineal presenta un elegante capitoneado que añade profundidad visual y confort. El diseño equilibrado entre lo clásico y lo contemporáneo lo convierte en una pieza versátil que complementa diversos estilos de decoración.',
                'price' => 2500.00,
                'price_formatted' => 'S/. 2,500.00',
                'image' => 'linealCapMarfil.jpg',
                'images' => ['linealCapMarfil.jpg'],
                'category' => 'Muebles de Sala',
                'specifications' => [
                    'Material' => 'Terciopelo marfil',
                    'Dimensiones' => '220cm x 95cm x 88cm',
                    'Capacidad' => '3-4 personas',
                    'Color' => 'Marfil',
                    'Garantía' => '2 años'
                ],
                'features' => [
                    'Capitoneado elegante',
                    'Terciopelo suave al tacto',
                    'Respaldo alto para mayor confort',
                    'Patas metálicas doradas',
                    'Diseño atemporal'
                ]
            ],
            [
                'slug' => 'sofa-picoloro',
                'name' => 'Sofá Picoloro',
                'description' => 'Mueble sencillo diseñado para espacios clásicos, gran comodidad y estilo',
                'long_description' => 'Un sofá de líneas limpias y diseño minimalista que prioriza la comodidad sin sacrificar el estilo. Perfecto para espacios que buscan un toque clásico con funcionalidad moderna, ideal para salas de estar acogedoras.',
                'price' => 1800.00,
                'price_formatted' => 'S/. 1,800.00',
                'image' => 'picoloro.jpg',
                'images' => ['picoloro.jpg'],
                'category' => 'Muebles de Sala',
                'specifications' => [
                    'Material' => 'Tela lino natural',
                    'Dimensiones' => '190cm x 85cm x 82cm',
                    'Capacidad' => '3 personas',
                    'Color' => 'Gris claro',
                    'Garantía' => '2 años'
                ],
                'features' => [
                    'Diseño minimalista',
                    'Tela de lino natural',
                    'Cojines mullidos',
                    'Estructura de madera',
                    'Fácil de combinar'
                ]
            ],
            [
                'slug' => 'abanico-vintage',
                'name' => 'Abanico Vintage',
                'description' => 'Diseño acanalado con estilo fino y de excelente calidad',
                'long_description' => 'Un sofá con diseño en forma de abanico que evoca la elegancia vintage con un toque contemporáneo. Su respaldo acanalado en forma de concha crea un efecto visual impresionante, convirtiéndolo en la pieza central de cualquier habitación.',
                'price' => 1800.00,
                'price_formatted' => 'S/. 1,800.00',
                'image' => 'abanico.jpg',
                'images' => ['abanico.jpg'],
                'category' => 'Muebles de Sala',
                'specifications' => [
                    'Material' => 'Terciopelo premium',
                    'Dimensiones' => '180cm x 90cm x 95cm',
                    'Capacidad' => '2-3 personas',
                    'Color' => 'Verde esmeralda',
                    'Garantía' => '2 años'
                ],
                'features' => [
                    'Diseño en forma de abanico',
                    'Respaldo acanalado',
                    'Estilo Art Deco',
                    'Terciopelo de lujo',
                    'Patas doradas'
                ]
            ]
        ];
    }

    public static function findBySlug($slug)
    {
        $products = self::all();
        foreach ($products as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }
        return null;
    }

    public static function getRelated($currentSlug, $limit = 3)
    {
        $products = self::all();
        $related = [];

        foreach ($products as $product) {
            if ($product['slug'] !== $currentSlug) {
                $related[] = $product;
            }
        }

        // Shuffle and limit
        shuffle($related);
        return array_slice($related, 0, $limit);
    }
}
