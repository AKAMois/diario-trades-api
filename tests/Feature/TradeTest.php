<?php

use App\Models\Trade;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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

    $respuesta = $this->getJson('/api/trades');

    $respuesta->assertOk();
    $respuesta->assertJsonCount(2);
});

it('muestra un trade', function () {
    $trade = Trade::create([
        'par' => 'EURUSD',
        'direccion' => 'buy',
        'lote' => 0.10,
        'entrada' => 1.10000,
        'stop_loss' => 1.09500,
        'fecha' => '2026-12-16'
    ]);

    $respuesta = $this->getJson('/api/trades/' . $trade->id);

    $respuesta->assertOk();
    $respuesta->assertJsonFragment(['par' => 'EURUSD']);
});

it('actualiza un trade', function () {
    $trade = Trade::create([
        'par' => 'EURUSD',
        'direccion' => 'buy',
        'lote' => 0.10,
        'entrada' => 1.10000,
        'stop_loss' => 1.09500,
        'fecha' => '2026-12-16'
    ]);

    $respuesta = $this->putJson('/api/trades/' . $trade->id, ['par' => 'USDCAD']);

    $respuesta->assertOk();
    $this->assertDatabaseHas('trades', ['par' => 'USDCAD']);
});

it('borra un trade', function () {
    $trade = Trade::create([
        'par' => 'EURUSD',
        'direccion' => 'buy',
        'lote' => 0.10,
        'entrada' => 1.10000,
        'stop_loss' => 1.09500,
        'fecha' => '2026-12-16'
    ]);

    $respuesta = $this->deleteJson('/api/trades/' . $trade->id);

    $respuesta->assertNoContent();
    $this->assertDatabaseMissing('trades', ['id' => $trade->id]);
});
