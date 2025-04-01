<?php

namespace Database\Seeders;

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
    }
}
