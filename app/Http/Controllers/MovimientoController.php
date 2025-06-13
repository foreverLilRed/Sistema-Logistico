<?php

namespace App\Http\Controllers;

use App;
use App\Exceptions\DevolucionIncompletaExcepction;
use App\Exceptions\StockInsuficienteException;
use App\Http\Requests\MovimientoRequest;
use App\Http\Resources\MovimientoResource;
use App\Models\Movimiento;
use App\Services\MovimientoService;
use DB;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MovimientoController extends Controller
{
    private MovimientoService $movimientoService;

    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
    }
    
    
    public function index(){
        return Inertia::render('Movimientos/Index');
    }
    public function create(){
        return Inertia::render('Movimientos/Create');
    }

    public function search(Request $request){
        $search = $request->query('search');

        $movimientos = Movimiento::filter($search)
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        return response()->json([
            'data' => MovimientoResource::collection($movimientos),
            'links' => $movimientos->toArray()['links'],
        ]);
    }
    public function store(MovimientoRequest $request)
    {
        $movibleType = "App\\Services\\" . $request->input('movible.movible_type')."Service";
        $movibleClase = "App\\Models\\" . $request->input('movible.movible_type');

        if (!class_exists($movibleType) || !class_exists($movibleClase)) {
            return response()->json([
                'error' => "Tipo de movimiento inválido: {$movibleType}, {$movibleClase}"
            ], 422);
        }
        

        try{
            DB::beginTransaction();

            $movibleInstance = new $movibleType();
            $movibleInstance->crearMovimiento($request->all());

            DB::commit();
            return response()->json(['success' => 'Movimiento creado'], 201); 
        } catch (StockInsuficienteException $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        } catch (DevolucionIncompletaExcepction $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (QueryException $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error en la base de datos: ' . $e->getMessage()], 500);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error inesperado: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Movimiento $movimiento){
        try {
            $this->movimientoService->borrarMovimiento($movimiento);
            return redirect()->route('movimientos.index')->with('success', 'Movimiento eliminado correctamente');
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Error al eliminar el movimiento']);
        }
    }
}
