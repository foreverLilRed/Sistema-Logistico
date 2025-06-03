<?php

namespace App\Http\Controllers;

use App\Http\Resources\ItemResource;
use App\Http\Resources\MovimientoResource;
use App\Http\Resources\StockResource;
use App\Models\Item;
use App\Models\Movimiento;
use App\Services\QRService;
use DB;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Session;

class ItemController extends Controller
{
    private QRService $qrService;

    public function __construct(QRService $qrService)
    {
        $this->qrService = $qrService;
    }
    public function index()
    {
        return Inertia::render('Item/Index');
    }

    public function search(Request $request)
    {
        $search = $request->query('search');

        $items = Item::filter($search)
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        return response()->json([
            'data' => ItemResource::collection($items),
            'links' => $items->toArray()['links'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Item/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:255'],
            'descripcion' => ['nullable', 'string', 'min:5'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'clasificacion_id' => ['required', 'integer', 'exists:clasificaciones,id'],
        ], [
            'nombre.required' => 'El nombre del item es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser un texto válido.',
            'descripcion.min' => 'La descripción debe tener al menos 5 caracteres.',
            'categoria_id.required' => 'Debe seleccionar una categoría.',
            'categoria_id.integer' => 'El ID de la categoría debe ser un número válido.',
            'categoria_id.exists' => 'La categoría seleccionada no existe en la base de datos.',
            'clasificacion_id.required' => 'Debe seleccionar una clasificación.',
            'clasificacion_id.integer' => 'El ID de la clasificación debe ser un número válido.',
            'clasificacion_id.exists' => 'La clasificación seleccionada no existe en la base de datos.',
        ]);

        try {
            DB::beginTransaction();
            $item = Item::create($validated);
            DB::commit();
            return redirect()->route('items.create');
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return Inertia::render('Item/Show', [
            'item' => new ItemResource($item),
            'stocks' => StockResource::collection($item->stocks),
            'movimientos' => MovimientoResource::collection(
                Movimiento::whereIn('stock_id', $item->stocks->pluck('id'))->latest()->limit(20)->get()
            ),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        try {
            DB::beginTransaction();

            if ($item->stocks()->exists()) {
                $stocks = $item->stocks()->pluck('id')->toArray();
                $lista = implode(', ', $stocks);

                throw new Exception('No se puede eliminar el ítem porque tiene uno o varios stocks asociados: ' . $lista);
            }

            $item->delete();

            DB::commit();

            return back()->with('success', 'Producto eliminado correctamente');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Error al eliminar el ítem: ' . $e->getMessage()]);
        }
    }

    public function qrView(Item $item)
    {
        $item->load('clasificacion');

        $qr = $this->qrService->generateQRCode($item);

        return response()->json([
            'qr' => $qr,
        ]);
    }

    public function qrShow(Item $item)
    {
        $item->load(['clasificacion','stocks']);

        return Inertia::render('Item/QRView', [
            'item' => new ItemResource($item)
        ]);
    }

    public function busquedaSimilares(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
        ]);

        $search = $validated['nombre'];
        $palabras = preg_split('/\s+/', trim($search));

        try {
            $items = Item::where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra) {
                    $query->whereRaw("nombre COLLATE utf8mb4_general_ci LIKE ?", ["%{$palabra}%"]);
                }
            })
                ->take(10)
                ->get();

            return response()->json(ItemResource::collection($items), 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al buscar ítems similares: ' . $e->getMessage()
            ], 500);
        }
    }
}
