<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('species', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cientifico');
            $table->string('categoria')->default('Doméstica');
            $table->text('descripcion');
            $table->string('dificultad')->default('Principiante');
            $table->string('esperanza_vida')->default('4 - 6 años');
            $table->string('temperatura')->default('22°C - 27°C');
            $table->string('peso_promedio')->default('250g - 450g');
            $table->string('alimentacion')->default('Insectívoro');
            $table->string('origen')->default('África');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('species');
    }
};