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
        $diasIngreso = (int) Configuracion::get('dias_tolerancia', env('DIAS_INGRESO', 7));

        return Inertia::render('Configuracion/Index', [
            'diasMes' => $diasMes,
            'diasIngreso' => $diasIngreso
        ]);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
            'dias_tolerancia' => 'required|integer|min:1|max:30',
        ]);
    
        foreach ($validatedData as $key => $value) {
            Configuracion::updateOrCreate(
                ['key' => $key], 
                ['value' => $value] 
            );
        }

        return redirect()->route('configuracion.index')->with('success', 'Configuración actualizada correctamente.');
    }
}
