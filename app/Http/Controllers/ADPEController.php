<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pelotao;
use App\Militar;
use App\Fato;
use App\AdpeAvaliacao;
use App\AdpeParametro;
use App\AdpeCampo;
use App\AdpesMilitar;
use App\AdpeListaCampos;
use App\AdpeMilitarCampo;
use App\CA;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ADPEController extends Controller
{
  public function index(Request $request)
  {
    if(Gate::denies('adpe'))abort(403, 'Unauthorized');
    $rota = 'adpes';

    $user = Auth::user();
    if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    }else{
      $curso = $request->curso;
    }
    if($curso == null){
      return view('util/curso_select', compact('rota'));
    }

    if(Gate::allows('adpe-manager')){ //Testa se tem permissão de administar
      $adpes = AdpeAvaliacao::
      where('curso_id', '=', $curso)-> //Linha que define o curso
      orderBy('id')->
      get();
      return view('adpe.dashboard', compact('adpes', 'curso'));
    }
    // else{
    //   $militares = (Pelotao::where('titulo', 'like', '%11%')->first())->militares;
    //   $nota_turma = 0;
    //   foreach ($militares as $m) {
    //     $m->nota = rand(10,100);
    //     $nota_turma += $m->nota;
    //   }
    //   $nota_media = $nota_turma / $militares->count();
    //   return view('adpe.index', compact('militares', 'nota_media'));
    // }
  }

  public function view($id)
  {
    $adpe = AdpeAvaliacao::find($id);
    if(is_null($adpe))abort(404);
    $cas = \App\CA::all();
    $discente = \App\Militar::where('pgrad_id', 18)->first();
    // $turmaDestaque[1] = \App\Pelotao::find(16);
    // $turmaDestaque[2] = \App\Pelotao::find(13);
    $turmaDestaque =[];
    $count = 0;
    foreach ($adpe->turmaDestaque() as $t) {
      $turmaDestaque[$count++] = $t;
    }

    $count = 0;
    $caDestaque = [];
    foreach ($adpe->caDestaque() as $c) {
      $caDestaque[$count++] = $c;
    }

    $discentes = $adpe->militarDestaque();
    $discenteDestaque = [];
    $count = 0;
    foreach ($discentes as $d) {
        $discenteDestaque[$count++] = $d;
    }
    // $discenteDestaque[3] = \App\Militar::where('pgrad_id', 18)->first();
    return view('adpe.view', compact('adpe', 'cas', 'discente', 'turmaDestaque', 'caDestaque', 'discenteDestaque'));
  }

  public function adpe_revisao()
  {
    //Seleciona o curso que o militar está ligado
    $user = Auth::user();
    if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso;
      $curso = $user->militar->curso_id;
    }else{
      $curso = null;
    }
    // Fim da seleção de curso
    $adpe = AdpeAvaliacao::where('status', 'revisao')->where('curso_id', 'like', is_null($curso)?'%':$curso)->first();
    // $adpe = AdpeAvaliacao::where('status', '=', 'publicada')->first();
    if(is_null($adpe))abort(404);
    $cas = \App\CA::all();
    $discente = \App\Militar::where('pgrad_id', 18)->first();
    // $turmaDestaque[1] = \App\Pelotao::find(16);
    // $turmaDestaque[2] = \App\Pelotao::find(13);
    $turmaDestaque =[];
    $count = 0;
    foreach ($adpe->turmaDestaque() as $t) {
      $turmaDestaque[$count++] = $t;
    }

    $count = 0;
    $caDestaque = [];
    foreach ($adpe->caDestaque() as $c) {
      $caDestaque[$count++] = $c;
    }

    $discentes = $adpe->militarDestaque();
    $discenteDestaque = [];
    $count = 0;
    foreach ($discentes as $d) {
        $discenteDestaque[$count++] = $d;
    }
    // $discenteDestaque[3] = \App\Militar::where('pgrad_id', 18)->first();
    return view('adpe.view', compact('adpe', 'cas', 'discente', 'turmaDestaque', 'caDestaque', 'discenteDestaque'));
  }

  public function adpe_publicada()
  {
    //Seleciona o curso que o militar está ligado
    $user = Auth::user();
    if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso;
      $curso = $user->militar->curso_id;
    }else{
      $curso = null;
    }
    // Fim da seleção de curso
    $adpe = AdpeAvaliacao::where('status', 'publicada')->where('curso_id', 'like', is_null($curso)?'%':$curso)->first();
    // $adpe = AdpeAvaliacao::where('status', '=', 'publicada')->first();
    if(is_null($adpe))abort(404);
    $cas = \App\CA::all();
    $discente = \App\Militar::where('pgrad_id', 18)->first();
    // $turmaDestaque[1] = \App\Pelotao::find(16);
    // $turmaDestaque[2] = \App\Pelotao::find(13);
    $turmaDestaque =[];
    $count = 0;
    foreach ($adpe->turmaDestaque() as $t) {
      $turmaDestaque[$count++] = $t;
    }

    $count = 0;
    $caDestaque = [];
    foreach ($adpe->caDestaque() as $c) {
      $caDestaque[$count++] = $c;
    }

    $discentes = $adpe->militarDestaque();
    $discenteDestaque = [];
    $count = 0;
    foreach ($discentes as $d) {
        $discenteDestaque[$count++] = $d;
    }
    // $discenteDestaque[3] = \App\Militar::where('pgrad_id', 18)->first();
    return view('adpe.view', compact('adpe', 'cas', 'discente', 'turmaDestaque', 'caDestaque', 'discenteDestaque'));
  }

  public function listaTurmas($dpe_id)
  {
      $adpe = AdpeAvaliacao::find($dpe_id);

      return view('adpe.lista-turmas', compact('adpe'));
  }


  public function listaDiscentes($dpe_id, $pelotao_id)
  {
      $adpe = AdpeAvaliacao::find($dpe_id);
      $pelotao = Pelotao::find($pelotao_id);

      return view('adpe.lista-discentes', compact('adpe', 'pelotao'));
  }

  public function lancamentoDados($adpe_id, $militar_id)
  {
    $lista = AdpeListaCampos::where('adpe_avaliacao_id', $adpe_id)->get();
    $itens_form = [];
    foreach ($lista as $lc) {
      if($lc->campo->permission == null || Gate::allows($lc->campo->permission->name)){
          // echo $lc->campo->permission;
          // exit();
          $adpesMilitar = AdpesMilitar::where('adpe_avaliacao_id', $adpe_id)->where('militar_id', $militar_id)->first();

          // var_dump($adpesMilitar->toArray()); exit();
          if($adpesMilitar != null){
            $adpesMilitar = $adpesMilitar->dados->where('adpe_campo_id', $lc->campo->id)->first();
            if($adpesMilitar != null){
              $lc->campo->valor = $adpesMilitar->valor;
              $lc->campo->adpe_militar_campos_id = $adpesMilitar->id;
            }
          }
          $itens_form[] = $lc->campo;

      }
    }
    $adpe = $lista->first()->adpe;
    $discente = Militar::find($militar_id);
    $adpesMilitar = AdpesMilitar::where('adpe_avaliacao_id', $adpe_id)->where('militar_id', $militar_id)->first();

    $data_inicio = $adpe->data_inicio;
    $data_final = $adpe->data_final;

      $positivas = Fato::where('comunicado_id', $militar_id)
      ->where('tipo_fato_id', 1)
      ->where('status_fato_id', 2)
      ->where('data_hora', '>', $data_inicio)
      ->where('data_hora', '<', $data_final)
      ->count();
      $negativas = Fato::where('comunicado_id', $militar_id)
      ->where('tipo_fato_id', 2)
      ->where('status_fato_id', '<>', 3)
      ->where('data_hora', '>', $data_inicio)
      ->where('data_hora', '<', $data_final)
      ->count();
    return view('adpe.form', compact('itens_form', 'adpe', 'discente', 'adpesMilitar', 'positivas', 'negativas'));
  }

  public function lancamentoDadosStore(Request $request)
  {
    $lista = AdpeListaCampos::where('adpe_avaliacao_id', $request->adpe_id)->get();
    $adpesMilitar = AdpesMilitar::where('adpe_avaliacao_id', $request->adpe_id)->where('militar_id', $request->militar_id)->first();
    if(is_null($adpesMilitar)){
      $adpesMilitar = new AdpesMilitar();
      $adpesMilitar->militar_id = $request->militar_id;
      $adpesMilitar->adpe_avaliacao_id = $request->adpe_id;
      $adpesMilitar->save();
    }
    // AdpeMilitarCampo

    // print_r($lista->toArray());
    // exit();
    foreach ($request->toArray() as $key => $value) {
      if($key != '_token' && $key != 'adpe_id' && $key != 'militar_id' && $key != 'funcoes_desempenhadas'){
        $campo = AdpeMilitarCampo::where('adpes_militar', $adpesMilitar->id)->where('adpe_campo_id',$key)->first();
        if(is_null($campo))$campo = new AdpeMilitarCampo();
        $campo->adpes_militar = $adpesMilitar->id;
        $campo->adpe_campo_id = $key;
        $campo->valor = $value;
        $item = $lista->where('adpe_campo_id', $key)->first();
        // var_dump($item->toArray());
        $campo->pontuacao = $item->campo->pontuacao;
        $campo->created_by = Auth::user()->militar->id;
        // print_r($campo->toArray());
        // print_r($lista->where('id', $key)->first()->campo->pontuacao);
        $campo->save();
      }elseif ($key == 'funcoes_desempenhadas' && Gate::allows('lanca-funcoes-gde')) {
        \App\AdpeMilitarFuncaos::where('adpes_militar', $adpesMilitar->id)->delete();
        foreach ($request->funcoes_desempenhadas as $item) {
            $funcao = \App\AdpeMilitarFuncaos::where('adpes_militar', $adpesMilitar->id)->where('adpe_funcaos_id',$item)->first();
            if(is_null($funcao))$funcao = new \App\AdpeMilitarFuncaos();
            $funcao->adpes_militar = $adpesMilitar->id;
            $funcao->adpe_funcaos_id = $item;
            $funcao->valor = 1;
            $item = \App\AdpeFuncao::find($item);
            $funcao->pontuacao = $item->pontuacao;
            $funcao->created_by = Auth::user()->militar->id;
            // var_dump($funcao->toArray());
            $funcao->save();
          }
      }
    }

    if(is_null($request->funcoes_desempenhadas) && Gate::allows('lanca-funcoes-gde')){
      \App\AdpeMilitarFuncaos::where('adpes_militar', $adpesMilitar->id)->delete();
    }
    return redirect()->back()->with('success', 'Salvo com sucesso!');
  }

  public function settings()
  {
    $settings = AdpeParametro::orderBy('titulo')->get();
    return view('adpe.settings', compact('settings'));
  }

  public function campos()
  {
    $campos = AdpeCampo::all();
    return view('adpe.campos', compact('campos'));

    
  }

  // public function deleteItemAvaliado(Request $request)
  // {
  //     $id = $request->input('id'); // Pegamos o ID via POST
  
  //     $deleted = AdpeCampo::deletarItem($id);
  
  //     if ($deleted) {
  //         return redirect()->route('adpe-campos')->with('success', 'Item excluído com sucesso!');
  //     }
  
  //     return redirect()->route('adpe-campos')->with('error', 'Erro ao excluir o item. Possivelmente já está cadastro para algum discente');
  // }

public function deleteItemAvaliado(Request $request)
{
    $id = $request->input('id');
    $item = AdpeCampo::find($id);

    if (!$item) {
        return back()->with('toast', ['type' => 'error', 'message' => 'Item não encontrado.']);
    }

    try {
        $item->delete();
        return back()->with('toast', ['type' => 'success', 'message' => 'Item excluído com sucesso!']);
    } catch (\Exception $e) {
        return back()->with('toast', ['type' => 'error', 'message' => 'Não foi possível excluir. O item está vinculado a uma Avaliação']);
    }
}



  public function campos_create()
  {
    return view('adpe.form-campos');
  }

  public function cas($adpe_id)
  {
    $adpe = AdpeAvaliacao::find($adpe_id);
    $pelotoes = \App\Pelotao::where('titulo', 'like', '%Pelot%')->get();
    $count = 1;

    $camposAvaliados = AdpeListaCampos::selectRaw('adpe_lista_campos.id, adpe_lista_campos.adpe_campo_id')
    ->join('adpe_militar_campos', 'adpe_militar_campos.adpe_campo_id', 'adpe_lista_campos.adpe_campo_id')
    ->where('adpe_avaliacao_id', $adpe->id)
    ->distinct()
    ->get();

    $camposAvaliadosAlfa = AdpeMilitarCampo::selectRaw('militars.id as militar_id, adpe_campos.id, c_a_s.id as \'c_a_id\', adpe_campos.titulo, sum(adpe_militar_campos.valor) as qtd')
    ->join('adpe_lista_campos', 'adpe_militar_campos.adpe_campo_id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpe_campos', 'adpe_campos.id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpes_militars', 'adpes_militars.id', 'adpe_militar_campos.adpes_militar')
    ->join('militars', 'militars.id', 'adpes_militars.militar_id')
    ->join('pelotaos', 'pelotaos.id', 'militars.pelotao_id')
    ->join('c_a_s', 'c_a_s.id', 'pelotaos.c_a_id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe->id)
    ->where('adpe_lista_campos.adpe_avaliacao_id', $adpe->id)
    ->where('c_a_s.id', 1)
    ->groupBy('adpe_campos.id')
    ->distinct('militar_id')
    ->get();
    // ->toSql();
    // echo "$camposAvaliadosAlfa";

    // foreach ($camposAvaliadosAlfa as $c) {
    //   echo "<br>". $c->titulo."<br>";
    // }
    // echo "Em manutenção.";
    // exit();

    $camposAvaliadosBravo = AdpeMilitarCampo::selectRaw('adpe_campos.id, adpe_campos.titulo,c_a_s.id as \'c_a_id\',  sum(adpe_militar_campos.valor) as qtd')
    ->join('adpe_lista_campos', 'adpe_militar_campos.adpe_campo_id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpe_campos', 'adpe_campos.id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpes_militars', 'adpes_militars.id', 'adpe_militar_campos.adpes_militar')
    ->join('militars', 'militars.id', 'adpes_militars.militar_id')
    ->join('pelotaos', 'pelotaos.id', 'militars.pelotao_id')
    ->join('c_a_s', 'c_a_s.id', 'pelotaos.c_a_id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe->id)
    ->where('adpe_lista_campos.adpe_avaliacao_id', $adpe->id)
    ->where('c_a_s.id', 2)
    ->groupBy('adpe_campos.id')
    ->distinct('militar_id')
    ->get();

    $camposAvaliadosCharlie = AdpeMilitarCampo::selectRaw('adpe_campos.id, adpe_campos.titulo,c_a_s.id as \'c_a_id\',  sum(adpe_militar_campos.valor) as qtd')
    ->join('adpe_lista_campos', 'adpe_militar_campos.adpe_campo_id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpe_campos', 'adpe_campos.id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpes_militars', 'adpes_militars.id', 'adpe_militar_campos.adpes_militar')
    ->join('militars', 'militars.id', 'adpes_militars.militar_id')
    ->join('pelotaos', 'pelotaos.id', 'militars.pelotao_id')
    ->join('c_a_s', 'c_a_s.id', 'pelotaos.c_a_id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe->id)
    ->where('adpe_lista_campos.adpe_avaliacao_id', $adpe->id)
    ->where('c_a_s.id', 3)
    ->groupBy('adpe_campos.id')
    ->distinct('militar_id')
    ->get();
    // var_dump($camposAvaliadosAlfa->toArray());
    // foreach ($camposAvaliadosAlfa as $key => $value) {
    //   echo $key . " " . $value. "<br>";
    // }
    // exit();
    // $aux = $camposAvaliadosAlfa->toArray(); $count = 0;
    // foreach ($camposAvaliados as $key => $campo) {
    //   echo "Campo: ".$campo->campo->titulo." -> ".$aux[$count++]['titulo']."<br>";
    // }
    // exit();

    // foreach ($camposAvaliados as $listaCampos) {
    //   $listaCampos
    // }
    $cas[] = $camposAvaliadosAlfa;
    $cas[] = $camposAvaliadosBravo;
    $cas[] = $camposAvaliadosCharlie;
    return view('adpe.cas', compact('cas', 'pelotoes', 'count', 'adpe', 'camposAvaliados', 'camposAvaliadosAlfa', 'camposAvaliadosBravo', 'camposAvaliadosCharlie'));
  }

  public function item_avaliado($adpe_id , $c_a_id, $item_id)
  {
    $militares = [];
    $ca = CA::find($c_a_id);
    $adpe = AdpeAvaliacao::find($adpe_id);
    $campoAvaliado = AdpeCampo::find($item_id);
    $militares = AdpeMilitarCampo::selectRaw('militars.id as militar_id, militars.nome_completo, adpe_campos.id, c_a_s.id as \'c_a_id\', adpe_campos.titulo, adpe_militar_campos.valor as qtd')
    ->join('adpe_lista_campos', 'adpe_militar_campos.adpe_campo_id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpe_campos', 'adpe_campos.id', 'adpe_lista_campos.adpe_campo_id')
    ->join('adpes_militars', 'adpes_militars.id', 'adpe_militar_campos.adpes_militar')
    ->join('militars', 'militars.id', 'adpes_militars.militar_id')
    ->join('pelotaos', 'pelotaos.id', 'militars.pelotao_id')
    ->join('c_a_s', 'c_a_s.id', 'pelotaos.c_a_id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe->id)
    ->where('adpe_campos.id', $item_id)
    ->where('adpe_militar_campos.valor', '>' , 0)
    ->where('c_a_s.id', $c_a_id)
    ->groupBy('militar_id')
    ->distinct('militar_id')
    // ->toSql();
    // echo $militares;
    ->get();

    // foreach ($militares as $m) {
    //   echo ($m->nome_completo . "<br>");
    // }
    // exit();

    return view('adpe.item_avaliado', compact('militares', 'adpe', 'campoAvaliado', 'ca'));
  }

  public function turmas($adpe_id)
  {
    $adpe = AdpeAvaliacao::find($adpe_id);
    // $pelotoes = \App\Pelotao::where('titulo', 'like', '%Pelot%')->get();
    $count = 1;

    // $pelotoes = \App\Pelotao::selectRaw('pelotaos.id, pelotaos.titulo, sum((adpe_militar_campos.valor * adpe_militar_campos.pontuacao)  )/10 as nota_media')
    // ->join('militars', 'militars.pelotao_id', 'pelotaos.id')
    // ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    // ->leftJoin('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    // ->leftJoin('adpe_militar_funcaos', 'adpe_militar_funcaos.adpes_militar', 'adpes_militars.id')
    // ->where('titulo', 'like', '%Pelot%')
    // ->where('adpes_militars.adpe_avaliacao_id', $adpe_id)
    // ->groupBy('pelotaos.id')
    // ->orderBy('nota_media', 'DESC')
    // ->get();

    $pelotoes = \App\Pelotao::selectRaw('pelotaos.id, pelotaos.titulo, sum((adpe_militar_campos.valor * adpe_militar_campos.pontuacao)  )/10 as nota_media')
    ->join('militars', 'militars.pelotao_id', 'pelotaos.id')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->leftJoin('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    ->leftJoin('adpe_militar_funcaos', 'adpe_militar_funcaos.adpes_militar', 'adpes_militars.id')
    ->where('titulo', 'like', '%Pelot%')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe_id)
    ->groupBy('pelotaos.id')
    ->orderBy('nota_media', 'DESC')
    ->get();

    foreach ($pelotoes as $p) {
      $nota_media = 0;
      $count = 0;
      foreach ($p->militares as $m){
          if($m->adpe($adpe_id) != null){
            // echo $m->user->nro_policia .' - '. $m->adpe($adpe_id)->nota();
            // echo '<br>';
            $nota_media = $nota_media + $m->adpe($adpe_id)->nota();
            $count++;
          }
      }
      $p->nota_media = $nota_media / $count;
      // echo '<br><h1>'.$p->titulo.' '.$p->media.'</h1>';
    }
    // TODO: colocar quais já foram lançados
    // exit();
    return view('adpe.turmas', compact('pelotoes', 'count', 'adpe'));
  }

  public function turma($adpe_id, $pelotao_id)
  {
    $adpe = AdpeAvaliacao::find($adpe_id);
    $pelotao = \App\Pelotao::find($pelotao_id);
    $count = 1;
    // $discentes = \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id, militars.pgrad_id, sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao)/10 as nota')
    // ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    // ->join('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    // ->where('adpes_militars.adpe_avaliacao_id', $adpe_id)
    // ->where('militars.pelotao_id', $pelotao_id)
    // ->groupBy('militars.id')
    // ->orderBy('nota', 'DESC')
    // ->get();

    $discentes = \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id, militars.pgrad_id,militars.pelotao_id,
    (SELECT sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao) /10 from adpe_militar_campos where adpe_militar_campos.adpes_militar = adpes_militars.id)
    +
    (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) /10 from adpe_militar_funcaos where adpe_militar_funcaos.adpes_militar = adpes_militars.id)
     as nota')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe_id)
    ->where('militars.pelotao_id', $pelotao_id)
    ->orderBy('nota', 'DESC')
    ->get();
    return view('adpe.turma', compact('pelotao', 'count', 'adpe', 'discentes'));
  }

  public function discentes($adpe_id)
  {
    $adpe = AdpeAvaliacao::find($adpe_id);
    // $discentes = \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id, militars.pgrad_id, sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao)/10 as nota')
    // ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    // ->join('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    // ->where('adpes_militars.adpe_avaliacao_id', $adpe_id)
    // ->groupBy('militars.id')
    // ->orderBy('nota', 'DESC')
    // ->get();
    $discentes = \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id, militars.pgrad_id, militars.pelotao_id,
    (SELECT sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao) /10 from adpe_militar_campos where adpe_militar_campos.adpes_militar = adpes_militars.id)
    +
    (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) /10 from adpe_militar_funcaos where adpe_militar_funcaos.adpes_militar = adpes_militars.id)
     as nota')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe_id)
    ->where('militars.pelotao_id', '!=', 37)
    ->orderBy('nota', 'DESC')
    ->get();
    // ;echo $discentes->toSql();
    // exit();
    $count = 1;
    return view('adpe.discentes', compact('count', 'adpe', 'discentes'));
  }

  public function discente($adpe_id, $militar_id)
  {
    $adpe = AdpeAvaliacao::find($adpe_id);
    $discente = Militar::find($militar_id);
    $adpeLancada = $discente->adpes->where('adpe_avaliacao_id', $adpe->id)->first();
    $count = 1;
    $funcoesDesempenhadas =  \App\AdpeMilitarFuncaos::where('adpes_militar', $adpeLancada->id)->get();
    return view('adpe.discente', compact('discente', 'count', 'adpe', 'adpeLancada', 'funcoesDesempenhadas'));
  }

  public function editListaCampos(Request $request)
  {
    $adpe = AdpeAvaliacao::find($request->adpe_id);
    $campos = AdpeCampo::all();
    return view('adpe.form-lista_campos', compact('adpe', 'campos'));
  }

  public function campo_store(Request $request)
  {
    $campo = new AdpeCampo();
    $campo->titulo = $request->titulo;
    $campo->pontuacao = $request->pontuacao;
    $campo->descricao = $request->descricao;
    $campo->type = $request->type;
    // print_r($campo->toArray());
    $campo->save();
    return redirect()->route('adpe-campos');
  }

  public function create_form(Request $request)
  {
    $adpe = AdpeAvaliacao::find($request->adpe_id);
    return view('adpe.form-create', compact('adpe'));
  }

  public function store(Request $request)
  {
    $user = Auth::user();
    $adpe = new AdpeAvaliacao();
    $adpe->data_inicio = $request->data_inicio;
    $adpe->data_final = $request->data_final;
    $adpe->titulo = $request->titulo;
    $adpe->created_by = Auth::user()->militar->id;
    $adpe->curso_id = $user->militar->curso_id;
    $adpe->save();
    $adpeCampos = AdpeCampo::all();
    foreach ($adpeCampos as $c) {
      $lc = new AdpeListaCampos();
      $lc->adpe_avaliacao_id = $adpe->id;
      $lc->adpe_campo_id = $c->id;
      $lc->save();
    }
    return redirect()->route('adpes');
  }

  public function update(Request $request)
  {
    $user = Auth::user();
    $adpe = AdpeAvaliacao::find($request->id);
    $adpe->data_inicio = $request->data_inicio;
    $adpe->data_final = $request->data_final;
    $adpe->titulo = $request->titulo;
    $adpe->created_by = Auth::user()->militar->id;
    $adpe->curso_id = $user->militar->curso_id;
    $adpe->save();
    return redirect()->route('adpes');
  }

  public function abrir(Request $request)
  {
    $adpe = AdpeAvaliacao::find($request->adpe_id);
    $adpe->status = "Aberta";
    $adpe->save();
    return redirect()->back();
  }

  public function fechar(Request $request)
  {
    $adpe = AdpeAvaliacao::find($request->adpe_id);
    $adpe->status = "Fechada";
    $adpe->save();
    return redirect()->back();
  }

  public function revisar(Request $request)
  {
    $adpe = AdpeAvaliacao::find($request->adpe_id);
    $adpe->status = "revisao";
    $adpe->save();
    return redirect()->back();
  }

  public function publicar(Request $request)
  {
    AdpeAvaliacao::where('status', '=', 'Publicada')->
    // where('curso_id', '=', $request->curso)-> altera somente do curso atual
    update(array('status' => 'Fechada'));
    $adpe = AdpeAvaliacao::find($request->adpe_id);
    $adpe->status = "Publicada";
    $adpe->save();
    return redirect()->back();
  }

  public function delete(Request $request)
  {
      $adpe = AdpeAvaliacao::find($request->adpe_id);
      // Verifica se o registro existe
      if ($adpe) {
          $adpe->curso_id = null;
          $adpe->save();
      }
      return redirect()->back()->with('message', 'Registro atualizado com sucesso!');
  }

// deprecated
  public function form()
  {
    $itens_form[] = (object) array(
                          'descricao' => 'A Cada 05 Servicos' ,
                          'pontos' => 10,
                          'id' => 1);
    $itens_form[] = (object) array(
                          'descricao' =>'Atividade de Iniciativa' ,
                          'pontos' => 30,
                          'id' => 2);

    $itens_form[] = (object) array(
                          'descricao' =>'Ocorrência de destaque Atuação Positiva' ,
                          'pontos' => 30,
                          'id' => 3);

    $itens_form[] = (object) array(
                          'descricao' =>'NOVO CAMPO' ,
                          'pontos' => 30,
                          'id' => 4);

    $itens_form[] = (object) array(
                          'descricao' =>'NOVO CAMPO' ,
                          'pontos' => 30,
                          'id' => 4);

    $itens_form[] = (object) array(
                          'descricao' =>'NOVO CAMPO' ,
                          'pontos' => 30,
                          'id' => 4);

    $itens_form[] = (object) array(
                          'descricao' =>'NOVO CAMPO' ,
                          'pontos' => 30,
                          'id' => 4);

    $itens_form[] = (object) array(
                          'descricao' =>'NOVO CAMPO' ,
                          'pontos' => 30,
                          'id' => 4);

    return view('adpe.form', compact('itens_form'));
  }

  // deprecated
  public function sheet()
  {
    if(Storage::exists('av-discentes.csv')){
      print_r($this->getNota('1776830'));
    }else{
      return  "Planilha de notas não encontrada";
    }
  }

  public function getNota($nro_policia)
  {
    if(Storage::exists('av-discentes.csv')){
      $notas = $this->getNotas();
      return $notas[$nro_policia];
    }else{
      return  null;
    }
  }

  public function getAvaliacao($nro_policia)
  {
    if(Storage::exists('av-discentes.csv')){
      $notas = $this->getNotas();
      return $notas[$nro_policia];
    }else{
      return  null;
    }
  }

  public function getNotas()
  {
    if(Storage::exists('av-discentes.csv')){
      return $this->readCSV(storage_path('app/av-discentes.csv'),array('delimiter' => ','));
    }else{
      return  null;
    }
  }

  private function readCSV($csvFile, $array)
  {
      $file_handle = fopen($csvFile, 'r');
      while (!feof($file_handle)) {
          $row = fgetcsv($file_handle, 0, $array['delimiter']);
          if(is_array($row))
          $line_of_text[strval($row[2])] = $row[4];
      }
      fclose($file_handle);
      return $line_of_text;
  }

  public function sheetGoogle()
  {
    $spreadsheet_url="https://docs.google.com/spreadsheets/d/e/2PACX-1vRHciX19wOlJgl7Cfnh4bgu0nKUMzPEs5o059XjBW434zSqbHGWnrM2GTuxqwUszdwc2RDJwgEMgYgr/pub?gid=302334975&single=true&output=csv";

    if(!ini_set('default_socket_timeout', 15)) echo "<!-- unable to change socket timeout -->";

    if (($handle = fopen($spreadsheet_url, "r")) !== FALSE) {
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $spreadsheet_data[] = $data;
        }
        fclose($handle);
    }
    else
        die("Problem reading csv");
  }

  public function lancamentoDadosGDEemAberto()
  {
    $gde = \App\AdpeAvaliacao::where('status', 'aberta')->first();
    if($gde != null){
      return $this->listaTurmas($gde->id);
    }
  }

  public function atualizaDadosGDE($adpe_id) //atualiza positivas e negativas
  {
      // $request->adpe_id = 5;
      // $requst->curso_id = 1;
      $adpe = AdpeAvaliacao::find($adpe_id);
      $discentes = \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id,adpes_militars.id as adpes_militars_id, militars.pgrad_id, militars.pelotao_id,
      (SELECT sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao) /10 from adpe_militar_campos where adpe_militar_campos.adpes_militar = adpes_militars.id)
      +
      (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) /10 from adpe_militar_funcaos where adpe_militar_funcaos.adpes_militar = adpes_militars.id)
       as nota')
      ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
      ->join('pelotaos', 'pelotaos.id', 'militars.pelotao_id')
      ->where('adpes_militars.adpe_avaliacao_id', $adpe->id)
      ->where('militars.pelotao_id', '!=', 37)
      ->where('pelotaos.curso_id', $adpe->curso_id)
      ->orderBy('nota', 'DESC')
      ->get();

      foreach ($discentes as $d) {
        $positivas = Fato::where('comunicado_id', $d->id)
        ->where('tipo_fato_id', 1)
        ->where('status_fato_id', 2)
        ->where('data_hora', '>', $adpe->data_inicio)
        ->where('data_hora', '<', $adpe->data_final)
        ->count();
        $negativas = Fato::where('comunicado_id', $d->id)
        ->where('tipo_fato_id', 2)
        ->where('status_fato_id', '<>', 1)
        ->where('status_fato_id', '<>', 3)
        ->where('data_hora', '>', $adpe->data_inicio)
        ->where('data_hora', '<', $adpe->data_final)
        ->count();
        // ->toSql();
        // echo $negativas;
        // exit();

        $positivasAdpe = AdpeMilitarCampo::where('adpes_militar', $d->adpes_militars_id)->where('adpe_campo_id', 5)->first();
        $negativasAdpe = AdpeMilitarCampo::where('adpes_militar', $d->adpes_militars_id)->where('adpe_campo_id', 4)->first();
        if(!is_null($positivasAdpe)){
          $positivasAdpe->valor = $positivas;
          $positivasAdpe->created_by = 2170;
          $positivasAdpe->save();
        }
        if(!is_null($negativasAdpe)){
          $negativasAdpe->valor = $negativas;
          $negativasAdpe->created_by = 2170;
          $negativasAdpe->save();
        }
        echo $d->nome_completo." Positivas=".$positivas." Negativas=".$negativas."<br>";
      }
  }

  public function atualizaPontuacaoGDE($adpe_id)
  {
    $adpe = AdpeAvaliacao::find($adpe_id);
    $discentes = \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id,adpes_militars.id as adpes_militars_id, militars.pgrad_id, militars.pelotao_id,
    (SELECT sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao) /10 from adpe_militar_campos where adpe_militar_campos.adpes_militar = adpes_militars.id)
    +
    (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) /10 from adpe_militar_funcaos where adpe_militar_funcaos.adpes_militar = adpes_militars.id)
     as nota')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->join('pelotaos', 'pelotaos.id', 'militars.pelotao_id')
    ->where('adpes_militars.adpe_avaliacao_id', $adpe->id)
    ->where('militars.pelotao_id', '!=', 37)
    ->where('pelotaos.curso_id', $adpe->curso_id)
    ->orderBy('nota', 'DESC')
    ->get();//113

    $campos = AdpeCampo::all();
    foreach ($discentes as $d) {
      $adpe = AdpesMilitar::where('adpe_avaliacao_id', $adpe_id)->where('militar_id', $d->id)->first();
      foreach ($campos as $c) {
        $campoAvalidado = $adpe->dados->where('adpe_campo_id', $c->id)->first();
        if( $campoAvalidado->pontuacao != $c->pontuacao){
          echo "Divergência encontrada no campo ".$c->titulo." pontuacao ".$c->pontuacao."pts: ".$campoAvalidado->pontuacao.'pts';
        }
      }
    }
  }
}
