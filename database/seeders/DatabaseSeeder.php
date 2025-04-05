<?php

namespace Database\Seeders;

use App\Models\Almacen;
use App\Models\Clasificacion;
use App\Models\Solicitante;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Pedro',
            'email' => 'projasma2002@gmail.com',
            'password' => '123456789'
        ]);

        Almacen::create([
            'nombre' => 'Almacen Principal',
            'direccion' => 'Primer Piso'
        ]);

        Solicitante::insert([
            [
                'tipo' => 'local',
                'area' => 'GTH',
                'encargado' => 'Macarena Luna'
            ],
            [
                'tipo' => 'local',
                'area' => 'Proyectos',
                'encargado' => 'Alejandro Gonzales'
            ],
            [
                'tipo' => 'local',
                'area' => 'Sistemas',
                'encargado' => 'Pedro Rojas',
            ],
            [
                'tipo' => 'local',
                'area' => 'Cobranzas',
                'encargado' => 'Juan Valdera'
            ]
        ]);

        Clasificacion::insert([
            [
                'nombre' => 'Suministro de trabajo',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Equipamiento laboral',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
