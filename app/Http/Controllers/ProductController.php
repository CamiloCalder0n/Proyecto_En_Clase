<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() //Listado de productos
    {
        return view('product.index', [
            // with('category') trae las categorías en una sola consulta extra
            // en vez de una por producto (problema N+1).
            'products'   => Product::with('category')->get(),
            'categorias' => Category::orderBy('name')->pluck('name'),
        ]);
    }

    public function create(){ //Formulario para crear un producto, id, name, description, price, stock, url
        return view('product.create', [
            'categorias'  => Category::orderBy('name')->pluck('name'),
            'siguienteId' => (Product::max('id') ?? 0) + 1,
        ]);
    }

    public function show($idProduct){ //Detalle de un producto, id, name, description, price, stock, url
        // findOrFail lanza el 404 automáticamente si el id no existe.
        $product = Product::with('category')->findOrFail($idProduct);

        // Fila de "relacionados": primero los de la misma categoría y,
        // si no alcanzan para llenar las 4 tarjetas, se completa con otros del catálogo.
        $otros = Product::with('category')->where('id', '!=', $product->id)->get();

        $relacionados = $otros->where('category_id', $product->category_id)
            ->concat($otros->where('category_id', '!=', $product->category_id))
            ->take(4)
            ->values();

        return view('product.show', compact('product', 'relacionados'));
    }
}
