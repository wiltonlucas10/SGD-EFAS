<?php

namespace App\Http\Controllers;
use App\Cidade;
use Illuminate\Http\Request;

class CidadeController extends Controller
{
    public function listaCidades()
    {
      return Cidade::all();
    }

    public function getJson(Request $request)
    {
      $cidades = Cidade::where('estado_id', $request->estado_id)->get();
      return response()->json($cidades, 200);
    }
}
