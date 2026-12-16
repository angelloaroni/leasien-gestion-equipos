<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('tipo');
            $table->string('cliente');
            $table->string('estado');
            $table->date('fecha_entrega');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
