<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() // Listado de productos
    {
        // with('category') trae la categoria de una vez y evita el problema N+1.
        // latest('id') pone primero lo mas nuevo: asi el producto recien creado
        // se ve de inmediato al volver al catalogo.
        $products = Product::with('category')->latest('id')->paginate(12);

        return view('product.index', compact('products'));
    }

    public function create() // Formulario para crear un producto
    {
        $categorias = Category::orderBy('name')->get();

        return view('product.create', compact('categorias'));
    }

    public function store(ProductRequest $request) // Guardar el producto nuevo
    {
        // validated() entrega solo los campos que pasaron las reglas del ProductRequest,
        // nunca lo que venga de mas en el formulario.
        Product::create($request->validated());

        return redirect()
            ->route('product.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(Product $product) // Detalle de un producto
    {
        // Route Model Binding: Laravel busca el producto por el id de la URL
        // y lanza un 404 solo si no existe. Ya no hace falta findOrFail().
        $product->load('category');

        // Otros productos de la misma categoria, sin repetir el que se esta viendo.
        $relacionados = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('product.show', compact('product', 'relacionados'));
    }

    public function edit(Product $product) // Formulario para editar un producto
    {
        $categorias = Category::orderBy('name')->get();

        return view('product.edit', compact('product', 'categorias'));
    }

    public function update(ProductRequest $request, Product $product) // Guardar los cambios
    {
        $product->update($request->validated());

        return redirect()
            ->route('product.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product) // Borrar el producto
    {
        $product->delete();

        return redirect()
            ->route('product.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
