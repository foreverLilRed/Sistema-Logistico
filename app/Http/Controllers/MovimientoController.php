<?php

namespace App\Http\Controllers;

use App;
use App\Exceptions\StockInsuficienteException;
use App\Http\Requests\MovimientoRequest;
use App\Models\Movimiento;
use App\Services\StockService;
use DB;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Inertia\Inertia;

class MovimientoController extends Controller
{
    
    public function create(){
        return Inertia::render('Movimientos/Create');
    }

    public function search(){
        
    }
    public function store(MovimientoRequest $request)
    {

        $stockService = new StockService();
        
        $movibleType = "App\\Models\\" . $request->input('movible.movible_type');

        if (!class_exists($movibleType)) {
            return response()->json(['error' => 'Tipo de movimiento inválido'], 422);
        }

        try{
            DB::beginTransaction();
            $stockService->disponible(
                $request->input('stock_id'),
                $request->input('monto'),
                $movibleType,
                true
            );

            $movible = $movibleType::create($request->input('movible'));

            Movimiento::create([
                'stock_id' => $request->input('stock_id'),
                'descripcion' => $request->input('descripcion'),
                'monto' => $request->input('monto'),
                'fecha' => $request->input('fecha'),
                'observaciones' => $request->input('observaciones'),
                'movible_id' => $movible->id,
                'movible_type' => $movibleType,
            ]);

            DB::commit();
            return response()->json(['success' => 'Movimiento creado'], 201); 
        } catch (StockInsuficienteException $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json(['error' => 'Registro no encontrado'], 404);
        } catch (QueryException $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error en la base de datos: ' . $e->getMessage()], 500);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error inesperado: ' . $e->getMessage()], 500);
        }
    }
}
