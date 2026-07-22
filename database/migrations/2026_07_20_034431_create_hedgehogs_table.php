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
    Schema::create('hedgehogs', function (Blueprint $table) {
        $table->id();
        
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
        
        $table->string('nombre')->nullable();
        $table->string('name')->nullable();
        $table->string('especie')->nullable();
        $table->string('specie')->nullable();
        $table->integer('edad')->nullable();
        $table->integer('age')->nullable();
        $table->text('foto_url')->nullable();
        $table->text('image_url')->nullable();
        $table->string('genero')->nullable();
        $table->float('peso')->nullable();
        $table->string('estado_salud')->nullable();
        $table->text('descripcion')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hedgehogs');
    }
};
