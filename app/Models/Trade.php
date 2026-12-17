<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trade extends Model
{
    /** @use HasFactory<\Database\Factories\TradeFactory> */
    use HasFactory;
    protected $fillable = ['par', 'direccion', 'lote', 'entrada', 'stop_loss', 'take_profit', 'salida', 'resultado', 'fecha', 'notas','rr'];
}
