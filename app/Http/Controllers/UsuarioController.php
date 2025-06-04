<?php

namespace App\Http\Controllers;

use App\Http\Resources\SolicitanteResource;
use App\Models\Area;
use App\Models\Solicitante;
use Illuminate\Http\Request;
use Inertia\Inertia;

//CONTROLADOR SOLO PARA USUARIOS LOCALES
class UsuarioController extends Controller
{
    public function index(){

        return Inertia::render('Usuarios/Index',[
            'areas' => Area::all()->map(fn($area) => ['nombre' => $area->nombre]),
            'usuarios' => fn() => SolicitanteResource::collection(Solicitante::all()),
        ]);
    }
}
