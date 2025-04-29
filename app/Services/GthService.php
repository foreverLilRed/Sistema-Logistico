<?php

namespace App\Services;

use App\Exceptions\GTHApiException;
use App\Exceptions\GTHApiUserNotFoundException;
use Http;
use Log;

class GthService
{
    protected string $baseUrl;
    protected array $defaultHeaders;

    public function __construct()
    {
        $this->baseUrl = env('SERVICE_GTH_URL');
        $this->defaultHeaders = [
            'Content-Type' => 'application/json',
        ];
    }

    public function buscarTrabajadores(string $busqueda = '')
    {

        $response = Http::get("{$this->baseUrl}/jefes", [
            'busqueda' => $busqueda
        ]);

        if ($response->successful()) {
            return $response->json()['data'];
        }

        throw new \Exception("Error al buscar trabajadores: " . $response->status());
    }

    public function buscarTrabajador($id)
    {
        $response = Http::get("{$this->baseUrl}/jefes/{$id}");

        if ($response->successful()) {
            return $response->json()['data'];
        }

        switch ($response->status()) {
            case 404:
                throw new GTHApiUserNotFoundException();
            default:
                throw new GTHApiException();
        }
    }

}