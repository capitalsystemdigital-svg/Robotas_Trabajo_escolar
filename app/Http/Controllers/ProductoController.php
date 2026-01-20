<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Muestra una lista de productos con opciones de filtrado y búsqueda.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter');

        $query = Producto::query();

        if ($search) {
            $query->where('nombre', 'like', '%' . $search . '%');
        }

        switch ($filter) {
            case 'abc':
                $query->orderBy('nombre');
                break;
            case 'existencia':
                $query->orderBy('existencia', 'desc');
                break;
            case 'talla':
                $query->orderBy('talla');
                break;
            case 'no_existencia':
                $query->where('existencia', 0);
                break;
            default:
                // No filter applied
                break;
        }

        $productos = $query->get();

        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Almacena un producto recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'talla' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'existencia' => 'required|integer|min:0',
        ]);

        // Verificar si ya existe un producto con el mismo nombre y talla
        $exists = Producto::where('nombre', $request->nombre)
                          ->where('talla', $request->talla)
                          ->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Ya existe un producto con el mismo nombre y talla.']);
        }

        $producto = new Producto();
        $producto->nombre = $request->nombre;
        $producto->talla = $request->talla;
        $producto->precio = $request->precio;
        $producto->existencia = $request->existencia;
        $producto->save();

        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente');
    }

    /**
     * Muestra el formulario para editar el producto especificado.
     */
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    /**
     * Actualiza el producto especificado en la base de datos.
     */
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'talla' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'existencia' => 'required|integer|min:0',
        ]);

        // Verificar si ya existe otro producto con el mismo nombre y talla (excepto el actual)
        $exists = Producto::where('nombre', $request->nombre)
                          ->where('talla', $request->talla)
                          ->where('id', '!=', $producto->id)
                          ->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Ya existe un producto con el mismo nombre y talla.']);
        }

        $producto->nombre = $request->nombre;
        $producto->talla = $request->talla;
        $producto->precio = $request->precio;
        $producto->existencia = $request->existencia;
        $producto->save();

        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente');
    }

    /**
     * Elimina el producto especificado de la base de datos.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente');
    }
}

