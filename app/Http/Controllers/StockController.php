<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovimientoResource;
use App\Http\Resources\StockResource;
use App\Models\Stock;
use App\Services\InventarioService;
use App\Services\MovimientoService;
use App\Services\StockService;
use DB;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Request as FacadeRequest;

class StockController extends Controller
{
    private StockService $stockService;
    private InventarioService $inventarioService;

    public function __construct(StockService $stockService, InventarioService $inventarioService)
    {
        $this->stockService = $stockService;
        $this->inventarioService = $inventarioService;
    }
    public function index(){

        $stockTotal = Stock::all()->sum(function ($stock) {
            return $this->stockService->stockTotal($stock->id);
        });

        $stockDisponible = Stock::all()->sum(function ($stock) {
            return $this->stockService->stockDisponible($stock->id);
        });

        $valor = Stock::all()->sum(function($stock){
            return $stock->costoTotal();
        });

        $predominante = $this->inventarioService->categoriaPredomintanteGeneral();

        return Inertia::render('Stocks/Index', [
            'total' => $stockTotal,
            'disponible' => $stockDisponible,
            'valor' => round($valor,2),
            'predominante' => $predominante->nombre ?? 'Inexistente'
        ]);
    }

    public function search(Request $request){
        $search = $request->query('search');

        $stocks = Stock::filter($search)
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'data' => StockResource::collection($stocks),
            'links' => $stocks->toArray()['links'],
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'unidad_id' => ['required', 'exists:unidades,id'],
            'stock_minimo' => ['required', 'integer', 'min:1']
        ],[
            'item_id.required' => 'El item es obligatorio',
            'item_id.exists' => 'El item no existe en la base de datos',
            'almacen_id.required' => 'El almacen es obligatorio',
            'almacen_id.exists' => 'El almacen no existe en la base de datos',
            'unidad_id.required' => 'La unidad es obligatoria',
            'unidad_id.exists' => 'La unidad no existe en la base de datos',
            'stock_minimo.required' => 'El stock mínimo es obligatorio',
            'stock_minimo.integer' => 'El stock mínimo debe ser un número entero',
            'stock_minimo.min' => 'El stock mínimo debe ser al menos 1'
        ]);
        try{

            DB::beginTransaction();
            $stock = Stock::create($validated);
            DB::commit();
            return response()->json(['success' => 'Stock #'.$stock->id.' creado'], 201); 
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function show(Stock $stock){
        $paginas_movimientos = FacadeRequest::query('movimientos', 5);
        $filtros = FacadeRequest::only(['inicio', 'fin']);
        return Inertia::render('Stocks/Show',[
            'stock' => new StockResource($stock),
            'movimientos' => fn() => MovimientoResource::collection(
                $stock->movimientos()->filter($filtros)
                ->with(['movible'])
                ->orderBy('created_at', 'desc')
                ->paginate($paginas_movimientos)
            ) 
        ]);
    }

    public function update(Request $request, Stock $stock){
        $validated = $request->validate([
            'stock_minimo' => ['required', 'integer', 'min:1']
        ],[
            'stock_minimo.required' => 'El stock mínimo es obligatorio',
            'stock_minimo.integer' => 'El stock mínimo debe ser un número entero',
            'stock_minimo.min' => 'El stock mínimo debe ser al menos 1'
        ]);
        try{
            DB::beginTransaction();
            $stock->update($validated);
            DB::commit();
            return redirect()->route('stocks.show',['stock' => $stock->id]);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]); 
        }
    }

    public function destroy(Stock $stock){
        try {
            DB::beginTransaction();

            $cantidadMovimientos = $stock->movimientos()->count();
    
            $stock->movimientos()->delete();  
    
            $stock->delete();
    
            DB::commit();
    
            return back()->with('success', 'Se eliminó el Stock #' . $stock->id . ' y sus '.$cantidadMovimientos.' movimientos correctamente');

        } catch (Exception $e) {
            DB::rollBack();
    
            return back()->with(['error' => 'Error al eliminar el stock y sus movimientos: ' . $e->getMessage()]);

        }
    }
}
