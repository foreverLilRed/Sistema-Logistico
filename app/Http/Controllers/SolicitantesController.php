<?php

namespace App\Http\Controllers;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\Request;

class SolicitantesController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function buscar(Request $request)
    {
        $usuarios = $this->userRepository->buscar($request->busqueda);

        return response()->json($usuarios);
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $usuarios = $this->userRepository->buscar($request->busqueda);

        return response()->json($usuarios);
    }

}
