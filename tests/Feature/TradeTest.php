<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

use App\Models\Trade;

it('crea un trade', function () {
    $respuesta = $this->postJson('/api/trades', [
        'par' => 'EURUSD',
        'direccion' => 'buy',
        'lote' => 0.10,
        'entrada' => 1.10000,
        'stop_loss' => 1.09500,
        'fecha' => '2026-12-16'
    ]);

    $respuesta->assertStatus(201);
    $this->assertDatabaseHas('trades', ['par' => 'EURUSD']);
});
it('no crea un trade sin datos', function () {
    $respuesta = $this->postJson('/api/trades', []);

    $respuesta->assertStatus(422);
});
it('lista los trades', function () {
    // 1. Preparar: crea 2 trades directamente en la base de datos
    Trade::create([
        'par' => 'GBPUSD',
        'direccion' => 'sell',
        'lote' => 0.10,
        'entrada' => 1.10000,
        'stop_loss' => 1.09500,
        'fecha' => '2026-12-16'
    ]);
    Trade::create([
        'par' => 'USDJPY',
        'direccion' => 'buy',
        'lote' => 0.10,
        'entrada' => 1.10000,
        'stop_loss' => 1.09500,
        'fecha' => '2026-12-16'
    ]);

    // 2. Actuar: llama a la API
    $respuesta = $this->getJson('/api/trades');

    // 3. Comprobar
    $respuesta->assertOk();
    $respuesta->assertJsonCount(2);
});
