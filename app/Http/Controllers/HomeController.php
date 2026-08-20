<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke() // Mostrar la página principal del landing
    {
        // Categorías que se muestran en la franja del home
        $categorias = [
            ['nombre' => 'Celulares',   'url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500&q=80'],
            ['nombre' => 'Audio',       'url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80'],
            ['nombre' => 'Gafas',       'url' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=500&q=80'],
            ['nombre' => 'Micrófonos',  'url' => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?w=500&q=80'],
            ['nombre' => 'Laptops',     'url' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&q=80'],
            ['nombre' => 'Accesorios',  'url' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&q=80'],
        ];

        // Productos destacados del landing (mismas llaves que en ProductController)
        $destacados = [
            [
                'id'          => 2,
                'name'        => 'iPhone Pro Max 256GB Titanio',
                'description' => 'Chip A18 Pro y cuerpo de titanio.',
                'price'       => 5890000,
                'stock'       => 7,
                'url'         => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=800&q=80',
                'category'    => 'Celulares',
                'rating'      => 4.9,
            ],
            [
                'id'          => 3,
                'name'        => 'Audífonos Inalámbricos Noise Cancel Pro',
                'description' => 'Cancelación activa de ruido y 40h de batería.',
                'price'       => 899000,
                'stock'       => 32,
                'url'         => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
                'category'    => 'Audio',
                'rating'      => 4.7,
            ],
            [
                'id'          => 6,
                'name'        => 'Laptop Pro 14" M4 16GB / 1TB SSD',
                'description' => 'Pantalla Liquid Retina XDR y 18h de autonomía.',
                'price'       => 8990000,
                'stock'       => 4,
                'url'         => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&q=80',
                'category'    => 'Laptops',
                'rating'      => 4.9,
            ],
            [
                'id'          => 4,
                'name'        => 'Gafas Inteligentes AR Vision One',
                'description' => 'Realidad aumentada y control por gestos.',
                'price'       => 1750000,
                'stock'       => 5,
                'url'         => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=800&q=80',
                'category'    => 'Gafas',
                'rating'      => 4.4,
            ],
            [
                'id'          => 5,
                'name'        => 'Micrófono de Condensador Studio USB',
                'description' => 'Patrón cardioide, ideal para streaming.',
                'price'       => 549000,
                'stock'       => 21,
                'url'         => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?w=800&q=80',
                'category'    => 'Micrófonos',
                'rating'      => 4.6,
            ],
            [
                'id'          => 7,
                'name'        => 'Smartwatch Serie 10 GPS + Celular',
                'description' => 'ECG, GPS de doble frecuencia y sumergible.',
                'price'       => 1490000,
                'stock'       => 18,
                'url'         => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=800&q=80',
                'category'    => 'Accesorios',
                'rating'      => 4.5,
            ],
            [
                'id'          => 10,
                'name'        => 'Teclado Mecánico RGB Switch Rojo',
                'description' => 'Switches hot-swappable y triple modo.',
                'price'       => 439000,
                'stock'       => 27,
                'url'         => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&q=80',
                'category'    => 'Accesorios',
                'rating'      => 4.7,
            ],
            [
                'id'          => 12,
                'name'        => 'Tablet Pro 11" 256GB + Lápiz Óptico',
                'description' => 'Pantalla de 120Hz y lápiz de baja latencia.',
                'price'       => 3250000,
                'stock'       => 11,
                'url'         => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=800&q=80',
                'category'    => 'Laptops',
                'rating'      => 4.5,
            ],
        ];

        return view('welcome', compact('categorias', 'destacados'));
    }
}
