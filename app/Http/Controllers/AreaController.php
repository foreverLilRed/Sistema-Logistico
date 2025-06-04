<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index(){
        return response()->json(Area::all());
    }

    public function store(Request $request){
        $validado = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $area = Area::create($validado);

        return redirect()->back()->with('success', 'Área '.$area->nombre . ' creada correctamente.');
    }
}
