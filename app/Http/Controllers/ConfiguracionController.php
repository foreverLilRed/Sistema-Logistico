<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ConfiguracionController extends Controller
{
    public function index(){
        $diasMes = Carbon::now()->daysInMonth;
        $diasIngreso = (int) Configuracion::get('dias_ingreso', env('DIAS_INGRESO', 7));

        return Inertia::render('Configuracion/Index', [
            'diasMes' => $diasMes,
            'diasIngreso' => $diasIngreso
        ]);
    }
}
