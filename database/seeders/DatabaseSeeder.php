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
            'name' => 'Pedro Alberto',
            'email' => 'sistemas@grupoavitare.com',
            'password' => '123456789'
        ]);

        User::factory()->create([
            'name' => 'Haler Diaz',
            'email' => 'logistica@grupoavitare.com',
            'password' => '732791N7321'
        ]);

        Almacen::create([
            'nombre' => 'Almacen Principal',
            'direccion' => 'Primer Piso'
        ]);

        Solicitante::insert([
            [
                'tipo' => 'local',
                'area' => 'GTH',
                'encargado' => 'Ricardo Solari'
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
            ],
            [
                'tipo' => 'local',
                'area' => 'Administracion',
                'encargado' => 'Stefania Nolivos'
            ],
            [
                'tipo' => 'local',
                'area' => 'Gerencia',
                'encargado' => 'Miguel Perez'
            ],
            [
                'tipo' => 'local',
                'area' => 'Comercial',
                'encargado' => 'Katherine Yamunaque'
            ],
            [
                'tipo' => 'local',
                'area' => 'Logistica',
                'encargado' => 'Haler Diaz'
            ],
            [
                'tipo' => 'local',
                'area' => 'Opartiva - Limpieza',
                'encargado' => 'Violeta Deza'
            ],
            [
                'tipo' => 'local',
                'area' => 'Movilidad',
                'encargado' => 'Wilder'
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
