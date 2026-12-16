<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->string('par');
            $table->string('direccion');
            $table->decimal('lote',8,2);
            $table->decimal('entrada',12,5);
            $table->decimal('stop_loss',12,5);
            $table->decimal('take_profit',12,5)->nullable();
            $table->decimal('salida',12,5)->nullable();
            $table->decimal('resultado',10,2)->nullable();
            $table->date('fecha');
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
