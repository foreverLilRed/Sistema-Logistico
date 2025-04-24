<?php

namespace App\Http\Controllers;

use App;
use App\Services\SegmentacionService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ServicioDinamicoController extends Controller
{
    protected array $serviciosPermitidos = [
        SegmentacionService::class
    ];

    protected array $metodosPermitidos = [
        'items_ingresados'
    ];

    public function __invoke(Request $request)
    {
        $servicioNombre = 'App\\Services\\' . $request->input('servicio') . 'Service';
        $metodo = $request->input('metodo');
        $data = $request->input('data', []);

        if (!in_array($servicioNombre, $this->serviciosPermitidos)) {
            return response()->json(['error' => 'Servicio no autorizado.'], 403);
        }

        if (!in_array($metodo, $this->metodosPermitidos)) {
            return response()->json(['error' => 'Método no autorizado.'], 403);
        }

        $servicio = App::make($servicioNombre);

        if (!method_exists($servicio, $metodo)) {
            return response()->json(['error' => 'Método no encontrado en el servicio.'], 404);
        }

        $data['inicio'] = !empty($data['inicio']) ? $data['inicio'] : Carbon::now()->startOfMonth()->toDateTimeString();
        $data['fin'] = !empty($data['fin']) ? $data['fin'] : Carbon::now()->toDateTimeString();

        $resultado = is_array($data)
            ? call_user_func_array([$servicio, $metodo], $data)
            : $servicio->{$metodo}($data);

        return response()->json([
            'resultado' => $resultado,
            'filtros' => [
                'inicio' => $data['inicio'],
                'fin' => $data['fin'],
            ],
        ]);
    }
}
