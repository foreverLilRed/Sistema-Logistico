<?php

namespace App\Http\Controllers;

use App\Http\Resources\SolicitanteResource;
use App\Models\Area;
use App\Models\Solicitante;
use DB;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;

//CONTROLADOR SOLO PARA USUARIOS LOCALES
class UsuarioController extends Controller
{
    public function index(){

        return Inertia::render('Usuarios/Index',[
            'areas' => Area::all()->map(fn($area) => [
                'id' => $area->id,
                'nombre' => $area->nombre
            ]),
            'usuarios' => fn() => SolicitanteResource::collection(Solicitante::all()),
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'area' => 'required|string',
            'encargado' => 'required|string|min:3',
        ]);

        try {
            Solicitante::create($validated);
            return redirect()->back()->with('success', 'Solicitante creado correctamente.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, Solicitante $solicitante){
        $validated = $request->validate([
            'area' => 'required|string',
            'encargado' => 'required|string|min:3',
        ]);

        try {
            $solicitante->update($validated);
            return redirect()->back()->with('success', 'Solicitante actualizado correctamente.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
