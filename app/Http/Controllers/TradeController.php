<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use Illuminate\Http\Request;

class TradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //devolver todos los trades ordenados por fecha de mas nuevo a mas viejo
        return Trade::orderBy('fecha', 'desc')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validar, crear y devolver el trade con codigo 201
        $datos = $request->validate([
            'par' => 'required|string',
            'direccion' => 'required|in:buy,sell',
            'lote'=>'required|numeric',
            'entrada'=>'required|numeric',
            'stop_loss'=>'required|numeric',
            'take_profit'=>'nullable|numeric',
            'salida'=>'nullable|numeric',
            'resultado'=>'nullable|numeric',
            'fecha'=>'required|date',
            'notas'=>'nullable|string'
        ]);

        $trade = Trade::create($datos);

        return response()->json($trade, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Trade $trade)
    {
        //devolver/mostrar trade
        return $trade;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trade $trade)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trade $trade)
    {
        //borrar un trade
        $trade->delete();
        return response()->noContent();
    }
}
