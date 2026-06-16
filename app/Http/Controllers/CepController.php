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
        try

        {   
            
            $cep = preg_replace(
                '/[^0-9]/',
                '',
                $request->cep
            );

            if(strlen($cep) !== 8){
                throw new Exception(
                    'O CEP deve conter 8 números'
                );
            }

            $dados = $viaCepService->buscarCep($cep);
        
            return view(
                'cep',
                [
                    'dados' => $dados
                ]
            );

        } catch (Exception $e){
            return view(
                'cep',
                ['erro' => $e->getMessage()]
            );
        }
    }
}
