<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ViaCepService
{
    public function buscarCep(string $cep)
    {
        try {
            Log::info(
                'consultando CEP',
                [
                    'cep' => $cep
                ]
            );
            
            $response = Http::timeout(5)->get("https://viacep.com.br/ws/{$cep}/json/");

            $response->throw();
            $dados = $response->json();
            if(isset($dados['erro'])){
                throw new Exception('CEP não encontrado');
            }

            if(!$dados){
                throw new Exception(
                    'Resposta Inválida de API'
                );
            }

            Log::info(
                'CEP encontrado',
                [
                    'cep' => $cep
                ]
            );
            
            return $dados;

            } catch (Exception $e){
                Log::error(
                    'Erro ao consultar CEP',
                    [
                        'cep' => $cep,
                        'erro' => $e->getMessage()
                    ]
                );

                throw $e;
            }
    }
}