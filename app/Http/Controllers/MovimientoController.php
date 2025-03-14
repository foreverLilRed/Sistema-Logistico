<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class MovimientoController extends Controller
{
    public function create(){
        return Inertia::render('Movimientos/Create');
    }
    public function store(Request $request)
    {
        
    }
}
