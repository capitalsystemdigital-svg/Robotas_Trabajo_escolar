<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    /**
     * Muestra una lista de usuarios.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter');

        $query = Usuario::query();

        if ($search) {
            $query->where('nombre', 'like', '%' . $search . '%');
        }

        switch ($filter) {
            case 'administradores':
                $query->where('rol', 'administrador');
                break;
            case 'cajeros':
                $query->where('rol', 'cajero');
                break;
            case 'abc':
                $query->orderBy('nombre');
                break;
            default:
                // No filter applied
                break;
        }

        $usuarios = $query->get();

        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Almacena un usuario recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:usuarios',
            'contraseña' => 'required|string|min:6',
            'rol' => 'required|string|in:administrador,cajero',
        ], [
            'correo.unique' => 'El correo electrónico ya está en uso.',
        ]);

        // Crear el usuario
        Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contraseña' => $request->contraseña, // Almacenar la contraseña sin encriptar
            'rol' => $request->rol,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Muestra el formulario para editar el usuario especificado.
     */
    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Actualiza el usuario especificado en la base de datos.
     */
    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:usuarios,correo,' . $usuario->id,
            'contraseña' => 'nullable|string|min:6',
        ]);

        $usuario->update([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contraseña' => $request->contraseña ? $request->contraseña : $usuario->contraseña, // Actualizar la contraseña sin encriptar
            'rol' => $request->rol,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente');
    }

    /**
     * Elimina el usuario especificado de la base de datos.
     */
    public function destroy(Usuario $usuario)
    {
        // Verificar si el usuario es el primero registrado
        if ($usuario->id === 1) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes eliminar el primer usuario registrado.');
        }

        // Eliminar el usuario
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente');
    }
    
}
