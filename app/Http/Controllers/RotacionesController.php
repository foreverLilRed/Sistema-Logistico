<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class RotacionesController extends Controller
{
    public function ingresos(){
        return Inertia::render('Rotaciones/Ingresos');
    }
}
