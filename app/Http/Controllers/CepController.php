<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultarCepRequest;
use App\Services\ViaCepService;
use Exception;

class CepController extends Controller
{
    public function index()
    {
        return view('cep');
    }

    public function consultar(
        ConsultarCepRequest $request,
        ViaCepService $viaCepService)
    {
        try {   
            $cep = preg_replace(
                '/[^0-9]/',
                '',
                $request->cep
            );

            $dados = $viaCepService->buscarCep($cep);
        
            return view(
                'cep',
                [
                    'dados' => $dados
                ]
            );

            }catch (Exception $e){
            return view(
                'cep',
                ['erro' => $e->getMessage(), 'cep' => $request->cep]
            );
        }
    }
}
