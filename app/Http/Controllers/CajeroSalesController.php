<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Producto;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use Dompdf\Dompdf;
class CajeroSalesController extends Controller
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

        return view('cajero.sales.index', compact('ventas', 'totalVentas', 'date', 'month'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('cajero.sales.create', compact('productos'));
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
    
            // Verificar si hay suficiente stock
            if ($producto->existencia >= $cantidad) {
                $subtotal = $producto->precio * $cantidad;
                $montoTotal += $subtotal;
    
                // Adjuntar el producto a la venta
                $venta->productos()->attach($producto->id, ['cantidad' => $cantidad]);
    
                // Reducir la existencia del producto
                $producto->existencia -= $cantidad;
                $producto->save();
            } else {
                return redirect()->route('cajero.sales.create')
                    ->with('error', 'No hay suficiente stock para el producto: ' . $producto->nombre);
            }
        }
        $request->validate([
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);
    
        $venta->update(['monto_total' => $montoTotal]);
    
        return redirect()->route('cajero.sales.index')->with('success', 'Venta creada exitosamente.');
    }

    public function show($id)
    {
        $venta = Sale::findOrFail($id);
        $venta->fecha_venta = Carbon::parse($venta->fecha_venta);
        return view('cajero.sales.show', compact('venta'));
    }

    public function edit($id)
    {
        $venta = Sale::findOrFail($id);
        $productos = Producto::all();
        return view('cajero.sales.edit', compact('venta', 'productos'));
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

        return redirect()->route('cajero.sales.index')->with('success', 'Venta actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $venta = Sale::findOrFail($id);
        $venta->productos()->detach();
        $venta->delete();

        return redirect()->route('cajero.sales.index')->with('success', 'Venta eliminada exitosamente.');
    }
    // Add this function in your SalesController
    public function ticket($id)
    {
        $venta = Sale::findOrFail($id);
        $venta->fecha_venta = Carbon::parse($venta->fecha_venta);
        return view('cajero.sales.ticket', compact('venta'));
    }

    public function exportTicketPdf($id)
    {
        $venta = Sale::findOrFail($id);
        $venta->fecha_venta = Carbon::parse($venta->fecha_venta);

        // Generar el PDF usando Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('cajero.sales.ticket', compact('venta')));

        // Opcional: configurar tamaño de papel y orientación
        $dompdf->setPaper('A4', 'portrait');

        // Opcional: habilitar o deshabilitar modo de vista previa
        $dompdf->set_option('isPhpEnabled', true);

        // Renderizar el PDF
        $dompdf->render();

        // Descargar el PDF con un nombre específico
        return $dompdf->stream('ticket_venta_'.$venta->id.'.pdf');
    }
    

}
