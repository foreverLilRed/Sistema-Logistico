<?php

use App\Http\Controllers\AlmacenesController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClasificacionController;
use App\Http\Controllers\ComprobantesController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistorialInventarioController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ResumenIngresosController;
use App\Http\Controllers\ResumenSalidasController;
use App\Http\Controllers\RotacionesController;
use App\Http\Controllers\SegmentacionCategorias;
use App\Http\Controllers\ServicioDinamicoController;
use App\Http\Controllers\SolicitantesController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Testing;
use App\Http\Controllers\UnidadController;
use App\Http\Controllers\UsuarioController;
use App\Http\Resources\AlmacenResource;
use App\Models\Almacen;
use App\Repositories\ApiUserRepository;
use App\Services\GthService;
use App\Services\InventarioService;
use App\Services\MovimientoService;
use App\Services\QRService;
use App\Services\SegmentacionService;
use Carbon\Carbon;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Log;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/',function(){
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::get('/categorias/search', [CategoriaController::class, 'search'])->name('categorias.search');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');

    Route::prefix('items')->group(function () {
        Route::get('/', [ItemController::class, 'index'])->name('items.index');
        Route::get('/create', [ItemController::class, 'create'])->name('items.create');
        Route::get('/search', [ItemController::class, 'search'])->name('items.search');
        Route::post('/', [ItemController::class, 'store'])->name('items.store');
        Route::get('/busqueda-similares', [ItemController::class, 'busquedaSimilares'])->name('items.busqueda-similares');
        Route::get('/{item}', [ItemController::class, 'show'])->name('items.show');
        Route::put('/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::get('/qr/{item}', [ItemController::class, 'qrView'])->name('items.qr');
        Route::get('/qr-show/{item}', [ItemController::class, 'qrShow'])->name('items.qr.show')->withoutMiddleware(['auth:sanctum', config('jetstream.auth_session'),'verified',]);
        Route::delete('/{item}',[ItemController::class, 'destroy'])->name('items.destroy');
    });

    Route::prefix('almacenes')->group(function () {
        Route::post('/', [AlmacenesController::class, 'store'])->name('almacenes.store');
        Route::get('/search', [AlmacenesController::class, 'search'])->name('almacenes.search');
    });

    Route::prefix('unidades')->group(function () {
        Route::get('/search', [UnidadController::class, 'search'])->name('unidades.search');
    });

    Route::prefix('stocks')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('stocks.index');
        Route::get('/search', [StockController::class, 'search'])->name('stocks.search');
        Route::get('/{stock}', [StockController::class, 'show'])->name('stocks.show');
        Route::post('/', [StockController::class, 'store'])->name('stocks.store');
        Route::put('/{stock}', [StockController::class, 'update'])->name('stocks.update');
        Route::delete('/{stock}', [StockController::class, 'destroy'])->name('stocks.destroy');
    });

    Route::prefix('movimientos')->group(function () {
        Route::get('/', [MovimientoController::class, 'index'])->name('movimientos.index');
        Route::get('/search', [MovimientoController::class, 'search'])->name('movimientos.search');
        Route::post('/', [MovimientoController::class, 'store'])->name('movimientos.store');
        Route::get('/create', [MovimientoController::class, 'create'])->name('movimientos.create');
        Route::delete('/{movimiento}', [MovimientoController::class, 'destroy'])->name('movimientos.destroy');
    });

    Route::prefix('reservas')->group(function () {
        Route::get('/search', [ReservaController::class, 'search'])->name('reservas.search');
    });

    Route::prefix('inventario')->group(function () {
        Route::get('/', HistorialInventarioController::class)->name('inventario');
    });

    Route::prefix('configuracion')->group(function () {
        Route::get('/', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::post('/',[ConfiguracionController::class, 'update'])->name('configuracion.update');
    });

    Route::prefix('invokables')->group(function () {
        Route::get('/resumen-ingresos', ResumenIngresosController::class);
        Route::get('/resumen-salidas', ResumenSalidasController::class);
        Route::get('/segmentacion-categorias', SegmentacionCategorias::class);
        Route::post('/servicios',ServicioDinamicoController::class);
    });

    Route::prefix('clasificaciones')->group(function () {
        Route::get('/search', [ClasificacionController::class, 'search'])->name('clasificaciones.search');
    });

    Route::prefix('/solicitantes')->group(function(){
        Route::get('/', [SolicitantesController::class, 'buscar'])->name('solicitantes.buscar');
    });

    Route::get('/comprobantes', [ComprobantesController::class, 'index']);

    Route::prefix('/usuarios')->group(function(){
        Route::get('/',[UsuarioController::class,'index']);
        Route::put('/{solicitante}',[UsuarioController::class,'update']);
        Route::post('/',[UsuarioController::class,'store'])->name('usuarios.store');
    });

    Route::prefix('/areas')->group(function(){
        Route::get('/', [AreaController::class, 'index'])->name('areas.index');
        Route::post('/', [AreaController::class, 'store'])->name('areas.store');
    });

    Route::prefix('reportes')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('reportes.index');
        Route::post('/salidas', [ReporteController::class, 'reporteSalidas'])->name('reportes.salidas');
        Route::post('/entradas', [ReporteController::class, 'reporteEntradas'])->name('reportes.entradass');
        Route::get('/consolidado-qr', [ReporteController::class, 'reporteConsolidadoQR'])->name('reportes.consolidado-qr');
    });
});
