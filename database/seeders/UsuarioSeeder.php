<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // NOTA: El proyecto actualmente usa contraseñas en texto plano.
        // Se recomienda encarecidamente cambiar esto a Bcrypt por seguridad.
        
        Usuario::create([
            'nombre' => 'Administrador',
            'correo' => 'admin@admin.com',
            'contraseña' => 'password',
            'rol' => 'administrador',
        ]);

        Usuario::create([
            'nombre' => 'Cajero de Prueba',
            'correo' => 'cajero@test.com',
            'contraseña' => 'password',
            'rol' => 'cajero',
        ]);
    }
}
