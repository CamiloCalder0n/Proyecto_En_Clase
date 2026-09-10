<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() //Listado de productos
    {
       // with('category') trae la categoria de una vez y evita una consulta por producto.
       $products = Product::with('category')->get();
       return view('product.index', compact('products'));
    }

    public function create(){ //Formulario para crear un producto, id, name, description, price, stock, url
        $categorias  = Category::pluck('name');   // la vista imprime {{ $categoria }} directo
        $siguienteId = (Product::max('id') ?? 0) + 1;

        return view('product.create', compact('categorias', 'siguienteId'));
    }

    public function show($idProduct){ //Detalle de un producto, id, name, description, price, stock, url
        $product = Product::with('category')->findOrFail($idProduct);

        // Otros productos de la misma categoria, sin repetir el que se esta viendo.
        $relacionados = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('product.show', compact('product', 'relacionados'));
    }
}
