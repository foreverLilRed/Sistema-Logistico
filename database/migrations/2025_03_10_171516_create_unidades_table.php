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
        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); 
            $table->timestamps();
        });

        DB::table('unidades')->insert([
            ['nombre' => 'Kilogramo', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Gramo', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Tonelada', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Litro', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Mililitro', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Metro cúbico', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Metro', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Centímetro', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Milímetro', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pulgada', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pie', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Yarda', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Unidad', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Caja', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Paquete', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Docena', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Galón', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Barril', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Saco', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Bolsa', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Botella', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Cubo', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Lata', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Sobre', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Blíster', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unidades');
    }
};
