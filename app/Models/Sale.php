<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = ['fecha_venta', 'monto_total'];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_sale', 'sale_id', 'producto_id')
                    ->withPivot('cantidad')
                    ->withTimestamps();
    }
    protected $dates = ['fecha_venta'];
}
