<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CepController extends Controller
{
    public function buscar($cep)
    {
        $cep = preg_replace('/[^0-9]/', '', $cep);

        $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");

        if ($response->failed()) {
            return response()->json([
                'erro' => 'Erro ao consultar CEP'
            ], 500);
        }

        return response()->json($response->json());
    }
}