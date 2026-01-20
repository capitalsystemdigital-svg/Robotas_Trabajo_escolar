<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Producto;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        // Recoger parámetros de filtro
        $date = $request->input('date');
        $month = $request->input('month');

        // Crear la query básica
        $query = Sale::query();

        // Filtrar por fecha específica si se proporciona
        if ($date) {
            $query->whereDate('fecha_venta', $date);
        }

        // Filtrar por mes específico si se proporciona
        if ($month) {
            // Extraer el año y mes del input de tipo month
            $year = Carbon::parse($month)->year;
            $month = Carbon::parse($month)->month;
            $query->whereYear('fecha_venta', $year)->whereMonth('fecha_venta', $month);
        }

        // Obtener los resultados de la query
        $ventas = $query->orderBy('fecha_venta', 'desc')->get();

        // Calcular el total de ventas
        $totalVentas = $query->sum('monto_total');

        foreach ($ventas as $venta) {
            $venta->fecha_venta = Carbon::parse($venta->fecha_venta);
        }

        return view('sales.index', compact('ventas', 'totalVentas', 'date', 'month'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('sales.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $venta = Sale::create([
            'monto_total' => 0,
            'fecha_venta' => now(),
        ]);

        $montoTotal = 0;
        foreach ($request->productos as $productoData) {
            $producto = Producto::find($productoData['id']);
            $cantidad = $productoData['cantidad'];
            $subtotal = $producto->precio * $cantidad;
            $montoTotal += $subtotal;
            $venta->productos()->attach($producto->id, ['cantidad' => $cantidad]);
            $producto->existencia -= $cantidad;
            $producto->save();
        }

        $venta->update(['monto_total' => $montoTotal]);

        return redirect()->route('sales.index')->with('success', 'Venta creada exitosamente.');
    }

    public function show($id)
    {
        $venta = Sale::findOrFail($id);
        $venta->fecha_venta = Carbon::parse($venta->fecha_venta);
        return view('sales.show', compact('venta'));
    }

    public function edit($id)
    {
        $venta = Sale::findOrFail($id);
        $productos = Producto::all();
        return view('sales.edit', compact('venta', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $venta = Sale::findOrFail($id);
        $venta->productos()->detach();

        $montoTotal = 0;
        foreach ($request->productos as $productoData) {
            $producto = Producto::find($productoData['id']);
            $cantidad = $productoData['cantidad'];
            $subtotal = $producto->precio * $cantidad;
            $montoTotal += $subtotal;
            $venta->productos()->attach($producto->id, ['cantidad' => $cantidad]);
        }

        $venta->update(['monto_total' => $montoTotal]);

        return redirect()->route('sales.index')->with('success', 'Venta actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $venta = Sale::findOrFail($id);
        $venta->productos()->detach();
        $venta->delete();

        return redirect()->route('sales.index')->with('success', 'Venta eliminada exitosamente.');
    }
    // Add this function in your SalesController
public function ticket($id)
{
    $venta = Sale::findOrFail($id);
    $venta->fecha_venta = Carbon::parse($venta->fecha_venta);
    return view('sales.ticket', compact('venta'));
}

}
