<?php

namespace App\Repositories;

use Mockery\Matcher\AnyArgs;

interface UserRepositoryInterface{
    public function buscar($query);
    public function guardar(array $data);
    public function existe($id): bool;

    public function obtener($id);
}