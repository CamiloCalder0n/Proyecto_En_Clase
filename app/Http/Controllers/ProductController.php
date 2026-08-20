<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Catálogo de productos.
     * Todavía no hay base de datos, así que los datos viven aquí como array.
     * Cada producto tiene: id, name, description, price, stock, url
     * (category y rating son extra, solo para pintar la interfaz).
     */
    private array $products = [
        [
            'id'          => 1,
            'name'        => 'Smartphone Galaxy Ultra 5G 512GB',
            'description' => 'Pantalla AMOLED 6.8", cámara de 200MP, batería de 5000mAh y carga rápida de 45W.',
            'price'       => 4299000,
            'stock'       => 14,
            'url'         => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&q=80',
            'category'    => 'Celulares',
            'rating'      => 4.8,
        ],
        [
            'id'          => 2,
            'name'        => 'iPhone Pro Max 256GB Titanio',
            'description' => 'Chip A18 Pro, sistema de triple cámara y cuerpo de titanio de grado aeroespacial.',
            'price'       => 5890000,
            'stock'       => 7,
            'url'         => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=800&q=80',
            'category'    => 'Celulares',
            'rating'      => 4.9,
        ],
        [
            'id'          => 3,
            'name'        => 'Audífonos Inalámbricos Noise Cancel Pro',
            'description' => 'Cancelación activa de ruido, 40 horas de batería y audio espacial con seguimiento de cabeza.',
            'price'       => 899000,
            'stock'       => 32,
            'url'         => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
            'category'    => 'Audio',
            'rating'      => 4.7,
        ],
        [
            'id'          => 4,
            'name'        => 'Gafas Inteligentes AR Vision One',
            'description' => 'Lentes con realidad aumentada, audio integrado y control por gestos. Montura ultraliviana.',
            'price'       => 1750000,
            'stock'       => 5,
            'url'         => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=800&q=80',
            'category'    => 'Gafas',
            'rating'      => 4.4,
        ],
        [
            'id'          => 5,
            'name'        => 'Micrófono de Condensador Studio USB',
            'description' => 'Patrón cardioide, monitoreo en tiempo real y soporte antivibración. Ideal para streaming.',
            'price'       => 549000,
            'stock'       => 21,
            'url'         => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?w=800&q=80',
            'category'    => 'Micrófonos',
            'rating'      => 4.6,
        ],
        [
            'id'          => 6,
            'name'        => 'Laptop Pro 14" M4 16GB / 1TB SSD',
            'description' => 'Procesador de 12 núcleos, pantalla Liquid Retina XDR y 18 horas de autonomía real.',
            'price'       => 8990000,
            'stock'       => 4,
            'url'         => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&q=80',
            'category'    => 'Laptops',
            'rating'      => 4.9,
        ],
        [
            'id'          => 7,
            'name'        => 'Smartwatch Serie 10 GPS + Celular',
            'description' => 'Monitoreo de oxígeno en sangre, ECG, GPS de doble frecuencia y resistencia al agua 50m.',
            'price'       => 1490000,
            'stock'       => 18,
            'url'         => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=800&q=80',
            'category'    => 'Accesorios',
            'rating'      => 4.5,
        ],
        [
            'id'          => 8,
            'name'        => 'Gafas de Sol Polarizadas Tech Sport',
            'description' => 'Filtro UV400, lentes polarizados intercambiables y montura de fibra de carbono.',
            'price'       => 320000,
            'stock'       => 45,
            'url'         => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=800&q=80',
            'category'    => 'Gafas',
            'rating'      => 4.3,
        ],
        [
            'id'          => 9,
            'name'        => 'Parlante Bluetooth 360° Waterproof',
            'description' => 'Sonido envolvente de 60W, certificación IP67 y 24 horas de reproducción continua.',
            'price'       => 679000,
            'stock'       => 0,
            'url'         => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800&q=80',
            'category'    => 'Audio',
            'rating'      => 4.6,
        ],
        [
            'id'          => 10,
            'name'        => 'Teclado Mecánico RGB Switch Rojo',
            'description' => 'Switches hot-swappable, retroiluminación RGB por tecla y conexión triple modo.',
            'price'       => 439000,
            'stock'       => 27,
            'url'         => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&q=80',
            'category'    => 'Accesorios',
            'rating'      => 4.7,
        ],
        [
            'id'          => 11,
            'name'        => 'Micrófono de Solapa Inalámbrico Dual',
            'description' => 'Dos transmisores, reducción de ruido inteligente y alcance de 200 metros sin cables.',
            'price'       => 389000,
            'stock'       => 3,
            'url'         => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=800&q=80',
            'category'    => 'Micrófonos',
            'rating'      => 4.4,
        ],
        [
            'id'          => 12,
            'name'        => 'Tablet Pro 11" 256GB + Lápiz Óptico',
            'description' => 'Pantalla de 120Hz, chip de 8 núcleos y compatibilidad con lápiz de baja latencia.',
            'price'       => 3250000,
            'stock'       => 11,
            'url'         => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=800&q=80',
            'category'    => 'Laptops',
            'rating'      => 4.5,
        ],
    ];

    public function index() //Listado de productos
    {
        return view('product.index', [
            'products'   => $this->products,
            'categorias' => array_values(array_unique(array_column($this->products, 'category'))),
        ]);
    }

    public function create(){ //Formulario para crear un producto, id, name, description, price, stock, url
        return view('product.create', [
            'categorias'   => array_values(array_unique(array_column($this->products, 'category'))),
            'siguienteId'  => max(array_column($this->products, 'id')) + 1,
        ]);
    }

    public function show($idProduct){ //Detalle de un producto, id, name, description, price, stock, url
        $product = collect($this->products)->firstWhere('id', (int) $idProduct);

        // Si el id no existe en el catálogo devolvemos un 404
        if (! $product) {
            abort(404, 'El producto solicitado no existe.');
        }

        // Fila de "relacionados": primero los de la misma categoría y,
        // si no alcanzan para llenar las 4 tarjetas, se completa con otros del catálogo.
        $otros = collect($this->products)->where('id', '!=', $product['id']);

        $relacionados = $otros->where('category', $product['category'])
            ->concat($otros->where('category', '!=', $product['category']))
            ->take(4)
            ->values()
            ->all();

        return view('product.show', compact('product', 'relacionados'));
    }
}
