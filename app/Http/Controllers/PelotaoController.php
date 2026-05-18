<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\Militar;
use App\ResponsavelPelotao;
use App\Pelotao;
use App\CA;
use App\Curso;
use App\User;

class PelotaoController extends Controller
{
    public function index()
    {
      return view('pelotao.admin');
    }

    public function create()
    {
      $pelotao = new Pelotao();
      $cas = CA::orderBy('titulo', 'DESC')->get();
      $cursos = Curso::orderBy('id', 'DESC')->get();
      return view('pelotao.form', compact('pelotao', 'cas', 'cursos'));
    }

    public function form($id) //edição de pelotão / PELOTÃO
    {
      $pelotao = Pelotao::find($id);
      $cas = CA::orderBy('titulo', 'DESC')->get();
      $cursos = Curso::orderBy('id', 'DESC')->get();
      return view('pelotao.form', compact('pelotao', 'cas', 'cursos'));
    }

    public function store(Request $request)
    {
      $pelotao = new Pelotao();
      $pelotao->titulo = "PELOTÃO ". str_pad($request->titulo, 2, "0", STR_PAD_LEFT);;
      $pelotao->c_a_id = $request->ca;
      $pelotao->curso_id = $request->curso;
      $pelotao->save();
      return redirect()->back()->with('success', 'Pelotao cadastrado com sucesso!');
    }

    public function update(Request $request)
    {
      $pelotao = Pelotao::find($request->pelotao_id);
      if($pelotao->titulo != "ADM"){
        $pelotao->titulo = "PELOTÃO ". str_pad($request->titulo, 2, "0", STR_PAD_LEFT);;
      }
      $pelotao->c_a_id = $request->ca;
      $pelotao->curso_id = $request->curso;
      $pelotao->save();
      return redirect()->back()->with('success', 'Pelotao atualizado com sucesso!');
    }

    public function pelotoes(Request $request)
    {
      // if(Gate::denies('create-fato')){
      //   abort(403);
      // }



      $rota = 'PELOTÃOs';
      //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
      $user = Auth::user();
      if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
        $curso = $user->militar->curso_id;
      }else{
        $curso = $request->curso;
      }
      if($curso == null){
        return view('util/curso_select', compact('rota'));
      }
      // Fim da seleção de curso

      $pelotoes = Pelotao::where('pelotaos.titulo', 'like', '%Pelot%')
      // ->join('c_a_s', 'c_a_s.id', '=', 'pelotaos.c_a_id')
      // ->orderBy('c_a_s.descricao', 'asc')
      // ->orderBy('c_a_s.titulo', 'asc')
      ->where('curso_id', '=', $curso)
      ->get();
      // var_dump($militar->responsavel_pelotoes);
      // exit();
      return view('pelotao.index', compact('pelotoes'));
    }

    public function pelotao($id)
    {

      $pelotao = Pelotao::find($id);
      return view('pelotao.view', compact('pelotao'));
    }

    public function updateResponsavel(Request $request)
    {
      try{
        DB::beginTransaction();
        $militar_id = $request->militar_id;
        $pelotoes_atual = ResponsavelPelotao::where('responsavel_id', $militar_id)->get();
        $selecionados_ids = $request->pelotoes;
        //
        if($selecionados_ids != null){
          foreach ($pelotoes_atual as $atual) {
              $atual->delete();
          }
        }
        //
        foreach ($selecionados_ids as $id_pel) {
          $res_pel = new ResponsavelPelotao();
          $res_pel->responsavel_id = $militar_id;
          $res_pel->pelotao_id = $id_pel;
          $res_pel->save();
        }
        DB::commit();
        return response()->json([
            'msg' => 'OK '.implode(' ',$selecionados_ids),
        ], 200);
      }catch(\Exception $e){
        DB::rollback();
        return response()->json([
            'msg' => $e,
        ], 500);
      }

    }

    public function removerMilitarPELOTÃO(Request $request)
    {
      /*$militar->pelotao_id = 37;
      $militar->pgrad_id = 20;
      $militar->save();*/

      $militar = Militar::find($request->militar_id);
      $user_del = User::find($militar->user_id);
      $user_del->delete();

      $role_user = \App\RoleUser::where('role_id', 1)->where('user_id', $militar->user_id)->first();
      $role_user->delete();
      
      return redirect()->back()->with('success', 'Militar removido da PELOTÃO com sucesso!');
    }

    public function json(Request $request)
    {
      $pelotoes = Pelotao::where('curso_id', $request->curso_id)->get();
      return response()->json($pelotoes);
    }

    public function altera_ca(Request $request)
    {
      $pel = Pelotao::find($request->id);
      $pel->c_a_id = $request->ca_id;
      $pel->save();
      return redirect()->back()->with('success', 'CA/CIA alterada com sucesso!');
    }

    public function delete(Request $request)
    {
      echo $request->id."<br>";
      $pel = Pelotao::find($request->id);
      if($pel->militares->count() > 0){
        echo "Não excluir, ".$pel->militares->count()." militares no pelotão.";
        $msg = "Os militares devem ser removidos ou remanejados para outro pelotão, antes da exclusão.";
        $erros[] = $msg;
        return redirect()->back()->withErrors($erros);
      }
      $pel->delete();
      return redirect()->back()->with('success', 'Pelotão excluido com sucesso!');

    }
}
