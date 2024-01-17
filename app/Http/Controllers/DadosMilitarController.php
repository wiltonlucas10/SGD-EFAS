<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DadosMilitar;
use Illuminate\Support\Facades\Auth;

class DadosMilitarController extends Controller
{
    public function update(Request $request)
    {
      // echo "TESTE: "."$request->dados_id";
      // return response()->json("TESTE: "."$request->dados_id", 419);

      $dm = DadosMilitar::find($request->dados_id);
      // var_dump($dm->toArray());
      // exit();
      $dm->nome_pai = $request->nome_pai;
      $dm->nome_mae = $request->nome_mae;
      $dm->estado_civil_id = $request->estado_civil_id;
      $dm->nome_conjuge = $request->nome_conjuge;
      $dm->data_nascimento = $request->data_nascimento;
      $dm->cpf = $request->cpf;
      $dm->rg = $request->rg;
      $dm->escolaridade_id = $request->escolaridade_id;
      $dm->formacao_academica = $request->formacao_academica;
      $dm->naturalidade = $request->naturalidade;
      $dm->endereco_origem = $request->endereco_origem;
      $dm->complemento_origem = $request->complemento_origem;
      $dm->bairro_origem = $request->bairro_origem;
      $dm->cidade_origem_id  = $request->cidade_origem_id ;
      $dm->opm_origem  = $request->opm_origem ;
      $dm->endereco_atual  = $request->endereco_atual ;
      $dm->bairro_atual  = $request->bairro_atual ;
      $dm->cidade_atual_id  = $request->cidade_atual_id ;
      $dm->complemento_atual  = $request->complemento_atual ;
      $dm->habilidades  = $request->habilidades ;
      $dm->categoria_cnh  = $request->categoria_cnh ;
      $dm->categoria_credenciamento  = $request->categoria_credenciamento ;
      $dm->telefone1  = $request->telefone1 ;
      $dm->tipo_telefone1  = $request->tipo_telefone1 ;
      $dm->telefone2  = $request->telefone2 ;
      $dm->tipo_telefone2  = $request->tipo_telefone2 ;
      $dm->telefone3  = $request->telefone3 ;
      $dm->tipo_telefone3  = $request->tipo_telefone3 ;
      $dm->funcao_pm  = $request->funcao_pm ;

      // $dm->marca_armamento1  = $request->marca_armamento1 ;
      // $dm->modelo_armamento1  = $request->modelo_armamento1 ;
      // $dm->serial_armamento1  = $request->serial_armamento1 ;
      // $dm->craf_armamento1  = $request->craf_armamento1 ;
      // $dm->marca_armamento2  = $request->marca_armamento2 ;
      // $dm->modelo_armamento2  = $request->modelo_armamento2 ;
      // $dm->serial_armamento2  = $request->serial_armamento2 ;
      // $dm->craf_armamento2  = $request->craf_armamento2 ;

      // $dm->marca_veiculo1  = $request->marca_veiculo1 ;
      // $dm->modelo_veiculo1  = $request->modelo_veiculo1 ;
      // $dm->cor_veiculo1  = $request->cor_veiculo1 ;
      // $dm->placa_veiculo1  = $request->placa_veiculo1 ;
      // $dm->marca_veiculo2  = $request->marca_veiculo2 ;
      // $dm->modelo_veiculo2  = $request->modelo_veiculo2 ;
      // $dm->cor_veiculo2  = $request->cor_veiculo2 ;
      // $dm->placa_veiculo2  = $request->placa_veiculo2 ;

      $dm->save();
      $user = $dm->militar->user;
      $user->nome = mb_strtoupper($request->nome, 'UTF-8');
      $user->save();
      $militar = $dm->militar;
      $militar->nome_completo = mb_strtoupper($request->nome_completo, 'UTF-8');
      $militar->save();
      return redirect()->back();
    }

    public function updateVeiculo(Request $request)
    {
      // echo "TESTE: "."$request->dados_id";
      // return response()->json("TESTE: "."$request->dados_id", 419);

      $dm = DadosMilitar::find($request->dados_id);

      $dm->marca_veiculo1  = $request->marca_veiculo1 ;
      $dm->modelo_veiculo1  = $request->modelo_veiculo1 ;
      $dm->cor_veiculo1  = $request->cor_veiculo1 ;
      $dm->placa_veiculo1  = $request->placa_veiculo1 ;

      $dm->marca_veiculo2  = $request->marca_veiculo2 ;
      $dm->modelo_veiculo2  = $request->modelo_veiculo2 ;
      $dm->cor_veiculo2  = $request->cor_veiculo2 ;
      $dm->placa_veiculo2  = $request->placa_veiculo2 ;

      $dm->save();
      return redirect()->back();
    }

    public function updateArmamento(Request $request)
    {
      // echo "TESTE: "."$request->dados_id";
      // return response()->json("TESTE: "."$request->dados_id", 419);

      $dm = DadosMilitar::find($request->dados_id);

      $dm->marca_armamento1  = $request->marca_armamento1 ;
      $dm->modelo_armamento1  = $request->modelo_armamento1 ;
      $dm->serial_armamento1  = $request->serial_armamento1 ;
      $dm->craf_armamento1  = $request->craf_armamento1 ;

      $dm->marca_armamento2  = $request->marca_armamento2 ;
      $dm->modelo_armamento2  = $request->modelo_armamento2 ;
      $dm->serial_armamento2  = $request->serial_armamento2 ;
      $dm->craf_armamento2  = $request->craf_armamento2 ;

      $dm->save();
      return redirect()->back();
    }
}
