<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Viagem;
use App\Mensagem;
use App\Cidade;
use App\Estado;
use App\Pelotao;
use App\ResponsavelPelotao;

class ViagemController extends Controller
{
  public function index(Request $request)
  {
    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $rota = 'viagens';
    $user = Auth::user();
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }

    if (Gate::denies('validar-viagem')) {
      $viagens = Viagem::orderBy('data_ida', 'desc')->where('militar_id', Auth::user()->militar->id)->get();

      return view('viagens.index', compact('viagens'));
    } elseif (Gate::allows('super-user')) {
      $viagens = Viagem::
      join('militars', 'militars.id', 'viagems.militar_id')
      ->where('militars.curso_id', $curso)
      ->select('viagems.id as v_id', 'viagems.*')
      ->orderBy('viagems.created_at', 'desc')
      ->get();

      return view('viagens.despachadas', compact('viagens'));
    }

    $viagens = Viagem::
    join('militars', 'militars.id', 'viagems.militar_id')
    ->where('militars.curso_id', $curso)
    ->where('despachante_id', Auth::user()->militar->id)
    ->select('viagems.id as v_id', 'viagems.*')
    ->orderBy('viagems.created_at', 'desc')
    ->get();

    return view('viagens.despachadas', compact('viagens'));
  }

  public function view($id)
  {
    $v = Viagem::find($id);
    return view('viagens.view', compact('v'));
  }

  public function validarViagensAll(Request $request)
  {
    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $rota = 'validar-viagens-todas';
    $user = Auth::user();
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }
    // Fim da seleção de curso

    if (Gate::denies('validar-viagem'))
      abort(403, 'Unauthorized');
    $search_pelotao_id = $request->search_pelotao_id;
    $search_militar = $request->search_militar;
    $regPages = 10;

    $title = "Viagens de todas as Turmas";
    $viagens = Viagem::selectRaw('viagems.id, viagems.militar_id, viagems.data_ida, viagems.data_volta, viagems.destino, viagems.status_viagem_id')
      ->where('status_viagem_id', 1)
      ->join('militars', 'viagems.militar_id', 'militars.id')
      ->join('users', 'users.id', 'militars.user_id')
      ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
      ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
      ->where('militars.curso_id', $curso)
      ->paginate($regPages); // se tiver mostra todos os viagems
    $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->get();
    $route = 'validar-viagens-todas';

    return view('viagens.validar', compact('viagens', 'title', 'pelotoes', 'search_pelotao_id', 'search_militar', 'route'));
  }
  public function validarViagens(Request $request)
  {
    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $rota = 'validar-viagens';
    $user = Auth::user();
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }
    // Fim da seleção de curso

    if (Gate::denies('validar-viagem'))
      abort(403, 'Unauthorized');
    $search_pelotao_id = $request->search_pelotao_id;
    $search_militar = $request->search_militar;
    $regPages = 10;

    $user = Auth::user();
    if (Gate::denies('viagem-manager')) { // testa se tem permissão de gerenciar os viagems
      $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
      foreach ($queryPel as $p) {
        $pelotoes[] = $p->pelotao_id;// se não tem pega os pelotoes que é responsável
      }

      if (!isset($pelotoes))
        $pelotoes = [];
      $viagens = Viagem::selectRaw('viagems.id, viagems.militar_id, viagems.status_viagem_id, viagems.data_ida, viagems.data_volta, destino')
        ->join('militars', 'viagems.militar_id', '=', 'militars.id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->whereIn('pelotao_id', $pelotoes)
        ->where('status_viagem_id', 1)
        ->join('users', 'users.id', 'militars.user_id')
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
        ->where('militars.curso_id', $curso)
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->paginate($regPages);

      $pelotoes = Pelotao::where('titulo', 'like', '%turma%')
        ->where('militars.curso_id', $curso)->whereIn('id', $pelotoes)->get();


    } else {
      $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->where('curso_id', $curso)->get();
      $viagens = Viagem::selectRaw('viagems.id, viagems.militar_id, viagems.status_viagem_id, viagems.data_ida, viagems.data_volta, destino')
        ->join('militars', 'viagems.militar_id', '=', 'militars.id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->where('status_viagem_id', 1)
        ->join('users', 'users.id', 'militars.user_id')
        ->where('militars.curso_id', $curso)
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->paginate($regPages); // se tiver mostra todos os viagems
    }
    // exit();

    $title = "Viagens das minhas turmas"; // se tiver mostra todos os viagems
    $route = 'validar-viagens';
    return view('viagens.validar', compact('viagens', 'title', 'pelotoes', 'search_pelotao_id', 'search_militar', 'route'));
  }

  public function solicitar()
  {
    if (Gate::denies('solicitar-viagem'))
      abort(403, 'Unauthorized');
    $estados = Estado::all();
    $cidades = Cidade::where('estado_id', 11)->get();
    return view('viagens.form-solicitacao', compact('estados', 'cidades'));
  }

  public function destino($id)
  {
    $viagem = Viagem::find($id);
    return view('viagens.form-destino', compact('viagem'));
  }

  public function retorno($id)
  {
    $viagem = Viagem::find($id);
    return view('viagens.form-retorno', compact('viagem'));
  }

  public function store(Request $request)
  {
    if (Gate::denies('solicitar-viagem'))
      abort(403, 'Unauthorized');
    try {
      $cidade = Cidade::find($request->cidade_id);
      $estado = Estado::find($request->estado_id);
      $destino = $request->endereco . ", " . $request->bairro . ", " . $cidade->nome . ", " . $estado->nome;
      // var_dump($destino); exit();
      $viagem = new Viagem();
      $viagem->data_ida = $request->data_ida;
      $viagem->data_volta = $request->data_volta;
      $viagem->destino = $destino;
      $viagem->cidade_id = $request->cidade_id;
      $viagem->militar_id = Auth::user()->militar->id;
      $viagem->status_viagem_id = 1;
      // print_r($viagem->toArray());exit();
      $viagem->save();
      return redirect()->route('viagens')->with('success', 'Viagem solicitada com sucesso!');
    } catch (\Exception $e) {
      return back()->with('msg', $e);
    }
  }

  public function aprovar($id)
  {
    if (Gate::denies('validar-viagem')) {
      abort(403);
    }
    $user = Auth::user();
    $v = Viagem::find($id);
    $v->status_viagem_id = 2; //autorizada
    $v->despachante_id = $user->militar->id;
    $v->data_despacho = now();
    $v->save();
    $msg = new Mensagem();
    $msg->destinatario_id = $v->militar_id;
    $msg->remetente_id = $user->militar->id;
    $msg->assunto = "Autorização de viagem";
    $msg->texto = "
      Sua <a target=\"_black\" href=\"" . route('viagem', $v->id) . "\">solicitação</a> de viagem foi autorizada,  pelo " . $user->militar->pgrad->sigla . " PM " . $user->nome . ', em ' . $v->data_despacho->format('d/m/Y H:i') . "</a>
      ";
    $msg->save();
    return redirect()->back()->with('success', 'Solicitação de viagem <strong>Aprovada</strong> com sucesso!');
  }

  public function aprovarComObservacao(Request $request, $id)
  {
    if (Gate::denies('validar-viagem')) {
      abort(403);
    }
    $obs = empty($request->obs) ? '' : $request->obs;
    $user = Auth::user();
    $v = Viagem::find($id);
    $v->status_viagem_id = 2; //autorizada
    $v->despachante_id = $user->militar->id;
    $v->data_despacho = now();
    $v->save();
    $msg = new Mensagem();
    $msg->destinatario_id = $v->militar_id;
    $msg->remetente_id = $user->militar->id;
    $msg->assunto = "Autorização de viagem";
    // $msg->obs = $obs;
    $msg->texto = "
      Sua <a target=\"_black\" href=\"" . route('viagem', $v->id) . "\">solicitação</a> de viagem foi autorizada,  pelo " . $user->militar->pgrad->sigla . " PM " . $user->nome . ', em ' . $v->data_despacho->format('d/m/Y H:i') . "</a>
      <br><br>Obs: " . $obs;
    $msg->save();
    return response()->json($msg, 200);
  }

  public function reprovar($id)
  {
    if (Gate::denies('validar-viagem')) {
      abort(403);
    }
    $user = Auth::user();
    $v = Viagem::find($id);
    $v->status_viagem_id = 9; //não autorizada
    $v->despachante_id = $user->militar->id;
    $v->data_despacho = now();
    $v->save();
    $msg = new Mensagem();
    $msg->destinatario_id = $v->militar_id;
    $msg->remetente_id = $user->militar->id;
    $msg->assunto = "Autorização de viagem";
    $msg->texto = "
      Sua <a target=\"_black\" href=\"" . route('viagem', $v->id) . "\">solicitação</a> de viagem foi negada,  pelo " . $user->militar->pgrad->sigla . " PM " . $user->nome . ', em ' . $v->data_despacho->format('d/m/Y H:i') . "</a>
      ";
    $msg->save();
    return redirect()->back()->with('danger', 'Solicitação de Viagem <strong>reprovada</strong> com sucesso!');
  }

  public function excluir($id)
  {
    $user = Auth::user();
    $v = Viagem::find($id);
    if ($user->militar->id != $v->militar_id)
      abort(403);
    $v->delete();
    return redirect()->route('viagens')->with('success', 'Viagem excluida com sucesso!');
  }

  public function desistir($id)
  {
    $user = Auth::user();
    $v = Viagem::find($id);
    if ($user->militar->id != $v->militar_id)
      abort(403);
    $v->status_viagem_id = 5;
    $msg = new Mensagem();
    $msg->destinatario_id = $v->despachante_id;
    $msg->remetente_id = $v->militar_id;
    $msg->assunto = "Desistência de viagem";
    $msg->texto = "
      A <a target=\"_black\" href=\"" . route('viagem', $v->id) . "\">Viagem</a> solicitada,  pelo " . $v->militar->pgrad->sigla . " PM " . $v->militar->user->nome . ', em ' . $v->created_at->format('d/m/Y H:i') . ", foi cancelada. ";
    $msg->save();
    $v->save();
    return redirect()->route('viagens')->with('success', 'Viagem cancelada com sucesso!');
  }

  public function store_destino(Request $request, $id)
  {
    // echo $id; exit();
    $user = Auth::user();
    $v = Viagem::find($id);
    if ($user->militar->id != $v->militar_id)
      abort(403);

    $v->data_destino = $request->data_destino;
    $v->hora_destino = $request->hora_destino;

    $v->nome_militar_destino = $request->militar_destino;
    $v->nro_militar_destino = $request->nro_militar_destino;
    // $v->telefone_destino = $request->telefone_destino;

    $v->status_viagem_id = 3;
    $v->save();
    return redirect()->route('viagem', $id)->with('success', 'Viagem atualizada com sucesso!');
  }

  public function store_retorno(Request $request, $id)
  {
    $user = Auth::user();
    $v = Viagem::find($id);
    if ($user->militar->id != $v->militar_id)
      abort(403);

    $v->data_retorno_apm = $request->data_retorno;
    $v->hora_retorno_apm = $request->hora_retorno;
    $v->nome_militar_apm = $request->militar_retorno;
    $v->nro_militar_apm = $request->nro_militar_retorno;
    $v->status_viagem_id = 4;
    $v->save();
    return redirect()->route('viagem', $id)->with('success', 'Viagem atualizada com sucesso!');
  }

  private function getDadosViagem($id){
    $dadosViagem = new \stdClass();
    $dadosViagem = Viagem::find($id);
    return $dadosViagem;
  }

  public function getPDF($id)
  {
    $viagem = $this->getDadosViagem($id);

    if($viagem != null){
      $pdf = \PDF::loadView('pdf.guia_viagem', compact('viagem'));
      return $pdf->stream();
    }
    else{
      echo('Viagem não encontrada');
    }
  }
}
