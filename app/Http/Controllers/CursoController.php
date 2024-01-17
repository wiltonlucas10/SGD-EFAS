<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Curso;
use App\CA;
use App\Pelotao;

class CursoController extends Controller
{
  public function index()
  {
    return view('curso.index');
  }

  public function view(Request $request)
  {
    $curso = Curso::find($request->id);
    $cas =  CA::all();
    return view('curso.view', compact('curso', 'cas'));
  }

    public function create()
    {
      $curso = new Curso();
      return view('curso.form', compact('curso'));
    }

    public function store(Request $request)
    {
      $curso = new Curso();
      $curso->titulo = $request->titulo;
      $curso->descricao = $request->descricao;
      $curso->save();

      for ($i=0; $i < ($request->qtd_pelotoes + 1); $i++) {
        $p = new Pelotao();
        if($i == 0){
          $p->titulo =  "ADM";
        }else{
          $p->titulo =  "Turma ". str_pad($i, 2, "0", STR_PAD_LEFT);
        }
        $p->curso_id = $curso->id;
        $p->save();
      }
      return redirect()->route('cursos')->with('success', 'Curso cadastrado com sucesso!');
    }

    public function delete($id)
    {
      $curso = Curso::find($id);
      $curso->delete();
    }
}
