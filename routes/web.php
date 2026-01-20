<?php
use App\Http\Controllers\CajeroSalesController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/admin', function () {
    return view('admin');
});

Route::resource('productos', ProductoController::class);
Route::resource('usuarios', UsuarioController::class);
Route::resource('proveedores', ProveedorController::class);
Route::resource('sales', SalesController::class);

// Prefijo 'cajero/sales' para las rutas del CajeroSalesController
Route::prefix('cajero')->name('cajero.')->group(function () {
    Route::resource('sales', CajeroSalesController::class);
});
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


// Ruta para mostrar el formulario de inicio de sesión
Route::get('/login', function () {
    return view('login');
})->name('login');

// Ruta para procesar el inicio de sesión
Route::post('/login', function (Request $request) {
    $correo = $request->input('correo');
    $contraseña = $request->input('contraseña');

    // Buscar el usuario en la base de datos por correo y contraseña
    $user = DB::table('usuarios')->where('correo', $correo)->first();

    if (!$user || $user->contraseña !== $contraseña) {
        // Si el usuario no existe o la contraseña es incorrecta, redirigir de vuelta al formulario de inicio de sesión con un mensaje de error
        return redirect()->route('login')->with('error', 'Credenciales incorrectas');
    }

    // Verificar el rol y redirigir según el rol del usuario
    if ($user->rol === 'administrador') {
        return redirect('/admin');
    } elseif ($user->rol === 'cajero') {
        return redirect('/cajero/sales');
    } else {
    
        return redirect()->route('login')->with('error', 'Rol no válido');
    }
    
});
// Otras rutas que ya tengas definidas...

// Ruta para cerrar sesión
Route::get('/logout', function () {
    // Aquí puedes agregar la lógica necesaria para cerrar sesión, como por ejemplo:
    // Auth::logout(); // Cerrar sesión usando el facade Auth

    // Redirigir al usuario al inicio de sesión o a la página principal
    return redirect('/login'); // Cambia '/login' por la ruta a donde quieras redirigir después de cerrar sesión
})->name('logout');

Route::get('sales/{id}/ticket', [SalesController::class, 'ticket'])->name('sales.ticket');
Route::get('cajero/sales/{id}/ticket', [CajeroSalesController::class, 'ticket'])->name('cajero.sales.ticket');
// routes/web.php


Route::get('/cajero/sales/{id}/ticket', [CajeroSalesController::class, 'ticket'])->name('cajero.sales.ticket');
Route::get('/cajero/sales/{id}/export-pdf', [CajeroSalesController::class, 'exportTicketPdf'])->name('cajero.sales.export-pdf');
Route::prefix('cajero')->name('cajero.')->group(function () {
    Route::resource('sales', CajeroSalesController::class);
    Route::get('sales/{id}/ticket', [CajeroSalesController::class, 'ticket'])->name('sales.ticket');
    Route::get('sales/{id}/export-pdf', [CajeroSalesController::class, 'exportTicketPdf'])->name('sales.export-pdf');
});

