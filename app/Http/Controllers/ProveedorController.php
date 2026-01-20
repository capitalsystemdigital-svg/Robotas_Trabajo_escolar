<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;

class ProveedorController extends Controller
{
    /**
     * Muestra una lista de proveedores.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter');

        $query = Proveedor::query();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('nombre', 'like', '%' . $search . '%')
                      ->orWhere('producto', 'like', '%' . $search . '%');
            });
        }

        switch ($filter) {
            case 'nombre':
                $query->orderBy('nombre');
                break;
            case 'producto':
                $query->orderBy('producto');
                break;
            default:
                // No filter applied
                break;
        }

        $proveedores = $query->get();

        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Muestra el formulario para crear un nuevo proveedor.
     */
    public function create()
    {
        return view('proveedores.create');
    }

    /**
     * Almacena un proveedor recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:proveedor,nombre',
            'correo' => 'required|string|email|max:255|unique:proveedor,correo',
            'telefono' => 'required|string|max:20',
            'producto' => 'required|string|max:255',
        ], [
            'nombre.unique' => 'Ya existe un proveedor con este nombre.',
            'correo.unique' => 'Ya existe un proveedor con este correo electrónico.',
        ]);

        $proveedor = new Proveedor();
        $proveedor->nombre = $request->nombre;
        $proveedor->correo = $request->correo;
        $proveedor->telefono = $request->telefono;
        $proveedor->producto = $request->producto;
        $proveedor->save();

        return redirect()->route('proveedores.index')->with('success', 'Proveedor creado exitosamente');
    }

    /**
     * Muestra el formulario para editar el proveedor especificado.
     */
    public function edit($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        return view('proveedores.edit', compact('proveedor'));
    }

    /**
     * Actualiza el proveedor especificado en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255|unique:proveedor,nombre,' . $proveedor->id,
            'correo' => 'required|string|email|max:255|unique:proveedor,correo,' . $proveedor->id,
            'telefono' => 'required|string|max:20',
            'producto' => 'required|string|max:255',
        ], [
            'nombre.unique' => 'Ya existe un proveedor con este nombre.',
            'correo.unique' => 'Ya existe un proveedor con este correo electrónico.',
        ]);

        $proveedor->nombre = $request->nombre;
        $proveedor->correo = $request->correo;
        $proveedor->telefono = $request->telefono;
        $proveedor->producto = $request->producto;
        $proveedor->save();

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado exitosamente');
    }

    /**
     * Elimina el proveedor especificado de la base de datos.
     */
    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->delete();

        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado exitosamente');
    }
}
