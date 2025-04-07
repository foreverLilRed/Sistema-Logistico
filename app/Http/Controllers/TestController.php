<?php

namespace App\Http\Controllers;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\Request;

class TestController extends Controller
{
    protected $userRepository;

    // Laravel inyecta automáticamente el repositorio adecuado
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function jefes(){
        return $this->userRepository->buscar('');
    }
}
