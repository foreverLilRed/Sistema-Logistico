<?php

namespace App\Http\Controllers;

use App;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Http\JsonResponse;

class DriverController extends Controller
{
    public function handle(Request $request, $servicio, $metodo): JsonResponse
    {
        try {
            $claseServicio = "App\\Services\\" . ucfirst($servicio) . "Service";

            if (!class_exists($claseServicio)) {
                return response()->json([
                    'message' => 'Servicio no encontrado'
                ], 404);
            }

            $instanciaServicio = App::make($claseServicio);

            if (!method_exists($instanciaServicio, $metodo)) {
                return response()->json([
                    'message' => 'Método no encontrado'
                ], 404);
            }

            $data = $request->all();
            $resultado = call_user_func_array([$instanciaServicio, $metodo], $data);

            if ($resultado instanceof JsonResponse) {
                return $resultado;
            }

            if (is_null($resultado)) {
                return response()->json(null, 204);
            }

            return response()->json([
                'success' => true,
                'data' => $resultado
            ]);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error interno en el servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
