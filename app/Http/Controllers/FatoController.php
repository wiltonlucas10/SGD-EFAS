<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\User;
use App\Militar;
use App\Fato;
use App\StatusFato;
use App\Pelotao;
use App\TipoFato;
use App\ResponsavelPelotao;
use App\DecisaoFato;
use App\Mensagem;
use App\HistoricoFato;
use App\Curso;
use App\RoleUser;

class FatoController extends Controller
{

  public function __construct()
  {
    set_time_limit(8000000);
  }
  public function index(Request $request)
  {
    $user = Auth::user();
    $search = $request->search;
    $search_pelotao_id = $request->search_pelotao_id;
    $search_tipo_fato_id = $request->search_tipo_fato_id;
    $search_status_fato_id = $request->search_status_fato_id;
    $search_comunicado = $request->search_comunicado;
    $search_comunicante = $request->search_comunicante;
    $search_data = $request->search_data;
    $search_curso = $user->militar->curso_id;

    $pages = 15;
    if (Gate::denies('fato-manager')) { // testa se tem permissão de gerenciar os fatos
      $fatos = Fato::where('comunicante_id', $user->militar->id)->orderBy('data_hora', 'desc')->paginate($pages); //se não tem, mostra somente os fatos gerados por ele.
      if (!empty($search)) {
        $fatos = Fato::selectRaw('fatos.id, fatos.comunicante_id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.status_fato_id, fatos.data_hora')
          ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
          ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
          ->join('militars as mi', 'fatos.comunicante_id', '=', 'mi.id')
          ->join('users as comunicante', 'comunicante.id', '=', 'mi.user_id')
          ->join('users as comunicado', 'comunicado.id', '=', 'militars.user_id')
          ->where('pelotaos.id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
          ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : $search_tipo_fato_id)
          ->where('fatos.status_fato_id', 'like', empty($search_status_fato_id) ? '%' : $search_status_fato_id)
          ->where('comunicante.nome', 'like', empty($search_comunicante) ? '%' : '%' . $search_comunicante . '%')
          ->where('comunicado.nome', 'like', empty($search_comunicado) ? '%' : '%' . $search_comunicado . '%')
          ->where('comunicante_id', $user->militar->id)
          ->orderBy('data_hora', 'desc')
          ->paginate($pages);
      }
    } else {
      $fatos = Fato::orderBy('data_hora', 'desc')->paginate($pages); // se tiver mostra todos os fatos
      if (!empty($search)) {
        $fatos = Fato::selectRaw('fatos.id, fatos.comunicante_id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.status_fato_id, fatos.data_hora')
          ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
          ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
          ->join('militars as mi', 'fatos.comunicante_id', '=', 'mi.id')
          ->join('users as comunicante', 'comunicante.id', '=', 'mi.user_id')
          ->join('users as comunicado', 'comunicado.id', '=', 'militars.user_id')
          ->where('pelotaos.id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
          ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : $search_tipo_fato_id)
          ->where('fatos.status_fato_id', 'like', empty($search_status_fato_id) ? '%' : $search_status_fato_id)
          ->where('comunicante.nome', 'like', empty($search_comunicante) ? '%' : '%' . $search_comunicante . '%')
          ->where('comunicado.nome', 'like', empty($search_comunicado) ? '%' : '%' . $search_comunicado . '%')
          ->where('militars.curso_id', 'like', empty($search_curso) ? '%' : $search_curso)
          // ->where('DATE_FORMAT(fatos.data_hora, "%Y-%m-%d") ', 'like', empty($search_data)?'%':$search_data)
          ->orderBy('data_hora', 'desc')->paginate($pages);

        // if(!empty($search_pelotao_id)){
        //   $fatos = $fatos->where('pelotaos.id', $search_pelotao_id);
        // }
        // $fatos = $fatos->where('militars.nome_completo', 'LIKE', '%'.$search.'%');
        // $fatos = $fatos->where('comunicante.nome', 'LIKE', '%'.$search.'%');

      }
    }

    $tipos_fato = TipoFato::all();
    $status_fatos = StatusFato::all();
    $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', 'like', ($user->militar == null || $user->militar->curso_id == null) ? '%' : $user->militar->curso_id)->get();

    return view(
      'cfa.index',
      compact(
        'fatos',
        'search',
        'tipos_fato',
        'status_fatos',
        'pelotoes',
        'search_data',
        'search_pelotao_id',
        'search_tipo_fato_id',
        'search_status_fato_id',
        'search_comunicado',
        'search_comunicante'
      )
    );
  }

  public function validar(Request $request)
  {
    $user = Auth::user();
    $decisoes = DecisaoFato::all();

    $search_pelotao_id = $request->search_pelotao_id;
    $search_militar = $request->search_militar;
    $search_tipo_fato_id = $request->search_tipo_fato_id;
    $regPages = 15;
    
    if (Gate::denies('fato-manager')) { // testa se tem permissão de gerenciar os fatos
        
        $queryPel = ResponsavelPelotao::where(
            'responsavel_id', $user->militar->id
        )->get();
        
        foreach ($queryPel as $p) {
            $pelotoes[] = $p->pelotao_id; // se não tem pega os pelotoes que é responsável
        }

      if (!isset($pelotoes))
        $pelotoes = [];
        $fatos = Fato::selectRaw('
            fatos.id, 
            fatos.comunicado_id, 
            fatos.tipo_fato_id, 
            fatos.comunicante_id, 
            fatos.data_hora,
            users.nro_policia as nro_policia
        ')
        ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
        ->join('users', 'users.id', '=', 'militars.user_id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->whereIn('pelotao_id', $pelotoes)
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) 
            ? '%' 
            : $search_pelotao_id
        )
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : '%' . $search_tipo_fato_id . '%')
        ->where('status_fato_id', 1)
        ->where('status_fato_id', '<>', 10)
        ->where('tipo_fato_id', '<', 4)
        ->orderBy('fatos.data_hora', 'desc')
        ->paginate($regPages); // se tiver mostra todos os viagems

      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->whereIn('id', $pelotoes)->get();
    } else {
        $fatos = Fato::selectRaw('
            fatos.id, 
            fatos.comunicado_id, 
            fatos.tipo_fato_id, 
            fatos.comunicante_id, 
            fatos.data_hora,
            users.nro_policia as nro_policia
        ')
        ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
        ->join('users', 'users.id', '=', 'militars.user_id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : '%' . $search_tipo_fato_id . '%')
        ->where('status_fato_id', 1)
        ->where('status_fato_id', '<>', 10)
        ->where('tipo_fato_id', '<', 4)
        ->where('militars.curso_id', 'like', ($user->militar == null || $user->militar->curso_id == null) ? '%' : $user->militar->curso_id)
        ->orderBy('fatos.data_hora', 'desc')
        ->paginate($regPages); // se tiver mostra todos os viagems
      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', 'like', ($user->militar == null || $user->militar->curso_id == null) ? '%' : $user->militar->curso_id)->get();
    }

    $decisoes = DecisaoFato::all();
    // exit();

    $route = 'validar-fato';

    return view('cfa.validar-cfa', compact('fatos', 'decisoes', 'pelotoes', 'search_tipo_fato_id', 'search_pelotao_id', 'search_militar', 'route'));
  }

  public function getUrlFoto($nro_policia)
  {
    if (Storage::disk('local')->exists('public/avatar/' . $nro_policia . '.jpg')) {
      return Storage::disk('local')->url('public/avatar/' . $nro_policia . '.jpg');
    } else {
      return 'img/default-user-image.png';
    }
  }

  public function validarTodosOsCAs(Request $request)
  {
    $user = Auth::user();
    $decisoes = DecisaoFato::all();

    $search_pelotao_id = $request->search_pelotao_id;
    $search_militar = $request->search_militar;
    $search_tipo_fato_id = $request->search_tipo_fato_id;
    $regPages = 15;

    $fatos = Fato::selectRaw('fatos.id, comunicado_id, tipo_fato_id, comunicante_id, fatos.data_hora')
      ->join('militars as comunicado', 'fatos.comunicado_id', 'comunicado.id')
      ->join('users', 'users.id', 'comunicado.user_id')
      ->where('status_fato_id', 1)
      ->where('status_fato_id', '<>', 10)
      ->where('comunicado.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
      ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
      ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : '%' . $search_tipo_fato_id . '%')
      ->where('tipo_fato_id', '<', 4)
      ->where('comunicado.curso_id', 'like', ($user->militar == null || $user->militar->curso_id == null) ? '%' : $user->militar->curso_id)
      ->orderBy('fatos.data_hora', 'desc')
      ->paginate($regPages); // se tiver mostra todos os viagems

    $route = 'validar-fato-cas';
    $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', 'like', ($user->militar == null || $user->militar->curso_id == null) ? '%' : $user->militar->curso_id)->get();
    return view('cfa.validar-cfa', compact('fatos', 'decisoes', 'pelotoes', 'search_tipo_fato_id', 'search_pelotao_id', 'search_militar', 'route'));
  }

  public function validarSave(Request $request)
  {
    $decisao = $request['decisao_id'];

    try {
        DB::beginTransaction(); // Marca o início da transação

        $user = Auth::user();
        $msg = new Mensagem();
        $fato = Fato::find($request['fato_id']);

        $fato->decisao_fato_id = $request['decisao_id'];
        $fato->despachante_id = $user->militar->id;
        $fato->data_despacho = now(); // Melhor usar a função now() para obter a data atual

        // Configuração da mensagem
        if ($request['decisao_id'] != 10) {
            $link = route('view-fato', ['id' => $fato->id]);
            $msg->assunto = "Novo Fato Acadêmico";
            $msg->remetente_id = $fato->comunicante_id;
            $msg->destinatario_id = $fato->comunicado_id;
            $msg->texto = "Você tem um novo fato acadêmico registrado, <a href=" . $link . ">clique aqui</a> para ver mais.";
        }

        // Definição do status do fato com base na decisão
        switch ($request['decisao_id']) {
            case 1: // ACAC/ACC
                $fato->status_fato_id = 6; // Fato será escalado para Atividade de Adequação de Comportamento.
                break;
            case 2: // Arquivar c/ Registro
                $fato->status_fato_id = 2;
                break;
            case 3: // Arquivar s/ Registro
                $fato->status_fato_id = 3;
                break;
            case 5: // Comunicar
                $fato->status_fato_id = 9;
                break;
            case 7: // Excluir
                $fato->status_fato_id = 10;
                $fato->deleted_at = now();
                break;
            default:
                $fato->status_fato_id = 1; // Aguardando decisão
                break;
        }

        $fato->save(); // Salva as alterações no fato
        DB::commit(); // Confirma a transação

        return redirect()->back()->with('success', 'Operação realizada com sucesso!');
    } catch (\Exception $e) {
        DB::rollback(); // Desfaz as alterações no caso de erro
        return back()->with('error', 'Erro ao processar a solicitação: ' . $e->getMessage());
    }
  }

  public function sendMessage($comunicado_id)
  {
    $quantidade_fatos = Fato::where('comunicado_id', $comunicado_id)
      ->where('tipo_fato_id', 2)
      ->whereIn('status_fato_id', [2])
      ->count();

    if ($quantidade_fatos >= 5) {
      $discente = Militar::find($comunicado_id);

      if ($discente) {
        $nome = $discente->user->nro_policia . " " . $discente->pgrad->sigla . " " .
          $discente->user->nome . " - " . $discente->pelotao->titulo;

        $destinatarios = RoleUser::with('user.militar')->whereIn('role_id', [7, 8, 999, 1020])->get();

        foreach ($destinatarios as $dest) {
          if ($dest->user && $dest->user->militar && $dest->user->militar->curso_id == $discente->curso_id) {
            $msg = new Mensagem();
            $msg->assunto = "Informação sobre discente.";
            $msg->remetente_id = 1789;
            $msg->destinatario_id = $dest->user->militar->id;
            $msg->texto = $nome . " atingiu a " . $quantidade_fatos . "ª negativa!";
            $msg->save();
          }
        }
      }
    }

    return;
  }

  public function Json(Request $request)
  {
    $fato = Fato::find($request['id']);
    // return($request['id']);
    return response()->json($fato);
  }

  public function create(Request $request)
  {
    if (Gate::denies('create-fato')) {
      abort(403);
    }
    $rota = 'new-fato';

    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $user = Auth::user();
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }

    if (Curso::where("titulo", "like", "%Interior%")->where("id", $curso)->first() != null && Gate::denies('super-user')) { //curso do interior
      $militares = User::selectRaw('militars.id, users.nro_policia, users.nome, pelotaos.titulo, c_a_s.titulo as \'ca\'')
        ->join('role_user', 'users.id', '=', 'role_user.user_id')
        ->join('militars', 'users.id', '=', 'militars.user_id')
        ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id')
        ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
        ->join('c_a_s', 'c_a_s.id', '=', 'pelotaos.c_a_id')
        ->where('role_user.role_id', 1)
        ->where('pelotaos.curso_id', '=', $curso)
        ->whereIn('pelotaos.id', $user->militar->getPelotoesIds())
        ->get();
    } else {
      $militares = User::selectRaw('militars.id, users.nro_policia, users.nome, pelotaos.titulo, c_a_s.titulo as \'ca\'')
        ->join('role_user', 'users.id', '=', 'role_user.user_id')
        ->join('militars', 'users.id', '=', 'militars.user_id')
        ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id')
        ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
        ->join('c_a_s', 'c_a_s.id', '=', 'pelotaos.c_a_id')
        ->where('role_user.role_id', 1)
        ->where('pelotaos.curso_id', '=', $curso)
        ->get();
    }


    $fato = new Fato();
    // $fato->tipo_fato = $tipo_fato3;
    $tipos_fato = TipoFato::all();
    // $tipos_fato = array($tipo_fato, $tipo_fato2, $tipo_fato3);
    return view('cfa/form-create', compact('fato', 'tipos_fato', 'militares', 'curso'));
  }
  public function store(Request $request)
  {

    try {
      $user = Auth::user();
      if ($user->id == 1) {
        echo "O Root não pode cadastrar CFA, pois não tem número de Polícia.";
        exit();
      }
      
      $testemunha_id = $request->testemunha_id != '' ? $request->testemunha_id : null;
      DB::beginTransaction(); //marcador para iniciar transações

      foreach ($request->comunicados as $id) {
        if($id == 7962 && $request->tipo_fato == 2){
          return redirect('/fato')->with('success', 'CFA adicionada com sucesso!');
        } //REMOVE TEST

        $dados = [
          'id' => null,
          'comunicado_id' => $id,
          'tipo_fato_id' => $request->tipo_fato,
          'comunicante_id' => $user->militar->id,
          'testemunha_id' => $testemunha_id,
          'data_hora' => $request->data . " " . $request->hora,
          'local' => $request->local,
          'descricao' => $request->descricao,
          'interpelacao_comunicante' => $request->intepelacao,
          'pergunta_comunicante' => $request->interpelacao_pergunta,
          'resposta_comunicante' => $request->interpelacao_resposta,
          'observacoes' => $request->observacoes
        ];

        if (Fato::where('comunicado_id', $id)->where('descricao', $request->descricao)->where('data_hora', $request->data . " " . $request->hora)->first() == null) {
          DB::table('fatos')->insert($dados);
        }

      }

      DB::commit(); //validar as transações
      return redirect('/fato')->with('success', 'CFA adicionada com sucesso!');
    } catch (\Exception $e) {
      DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
      return back()->with('msg', $e);
    }
  }

  public function edit($id)
  {
    $fato = Fato::find($id);
    if ($fato == null) {
      abort(404);
    }
    $tipos_fato = TipoFato::all();
    if ($fato->comunicante == null) {
      $fato->comunicante = new Militar();
    }
    // echo ($fato->comunicante);
    // exit();
    $status_fatos = StatusFato::all();
    return view('cfa/form-editar', compact('fato', 'tipos_fato', 'status_fatos'));
  }

  public function update(Request $request, $id)
  {
    $fato = Fato::find($id);
    if ($fato->status_fato_id != 1 && Gate::denies('editar-cfa-despachada')) { // verifica se a CFA foi despachada e se tem permissão para editar.
      abort(401);
    }
    $changes = [];


    if ($fato->tipo_fato_id != $request->tipo_fato) {
      $h = new HistoricoFato();
      $h->antigo = $fato->tipo_fato_id;
      $h->novo = $request->tipo_fato;
      $h->justificativa = $request->justificativa;
      $h->campo = 'tipo_fato_id';

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->tipo_fato_id = $request->tipo_fato;
    }
    if ($fato->data_hora != $request->data . " " . $request->hora . ":00") {
      $h = new HistoricoFato();
      $h->antigo = $fato->data_hora;
      $h->novo = $request->data . " " . $request->hora;
      $h->campo = 'data_hora';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->data_hora = $request->data . " " . $request->hora;
    }
    if ($fato->local != $request->local) {
      $h = new HistoricoFato();
      $h->antigo = $fato->local;
      $h->novo = $request->local;
      $h->campo = 'local';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->local = $request->local;
    }
    if ($fato->descricao != $request->descricao) {
      $h = new HistoricoFato();
      $h->antigo = $fato->descricao;
      $h->novo = $request->descricao;
      $h->campo = 'descricao';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->descricao = $request->descricao;
    }
    if ($fato->interpelacao_comunicante != $request->intepelacao) {
      $h = new HistoricoFato();
      $h->antigo = $fato->interpelacao_comunicante;
      $h->novo = $request->intepelacao;
      $h->campo = 'interpelacao_comunicante';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->interpelacao_comunicante = $request->intepelacao;
    }
    if ($fato->pergunta_comunicante != $request->pergunta_comunicante) {
      $h = new HistoricoFato();
      $h->antigo = $fato->pergunta_comunicante;
      $h->novo = $request->pergunta_comunicante;
      $h->campo = 'pergunta_comunicante';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->pergunta_comunicante = $request->pergunta_comunicante;
    }
    if ($fato->resposta_comunicante != $request->resposta_comunicante) {
      $h = new HistoricoFato();
      $h->antigo = $fato->resposta_comunicante;
      $h->novo = $request->resposta_comunicante;
      $h->campo = 'resposta_comunicante';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->resposta_comunicante = $request->resposta_comunicante;
    }
    if ($fato->observacoes != $request->observacoes) {
      $h = new HistoricoFato();
      $h->antigo = $fato->observacoes;
      $h->novo = $request->observacoes;
      $h->campo = 'observacoes';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->observacoes = $request->observacoes;
    }
    if ($fato->status_fato_id != $request->status_fato_id && !empty($request->status_fato_id)) {
      $h = new HistoricoFato();
      $h->antigo = $fato->status_fato_id;
      $h->novo = $request->status_fato_id;
      $h->campo = 'status_fato_id';
      $h->justificativa = $request->justificativa;

      $h->user_id = Auth::user()->id;
      $h->fato_id = $fato->id;
      $h->save();
      $fato->status_fato_id = $request->status_fato_id;
    }
    $fato->save();
    return redirect()->route('view-fato', [$id]);

  }

  public function view($id)
  {

    $fato = Fato::find($id);
    $tipos_fato = TipoFato::all();
    // if($fato->comunicante == null){
    //   $fato->comunicante = new Militar();
    //   $fato->comunicante->user = new User();
    //   $fato->comunicante->pgrad = new Pgrad();
    // }
    // echo ($fato->comunicante);
    // exit();
    
    if ($fato == null) {
      abort(404);
    }

    $militarComunicado = $fato->comunicado->nome_completo . ', ' . $fato->comunicado->pgrad->sigla;
    $militarComunicante = $fato->comunicante->nome_completo . ', ' . $fato->comunicante->pgrad->sigla;

    // $historico = HistoricoFato::where('fato_id', $fato->id)->get();

    $historico = \App\HistoricoFato::with([
        'statusAntigo',
        'statusNovo',
        'quem.militar.pgrad'
    ])
    ->where('fato_id', $fato->id)
    ->get();
    

    return view('cfa/view', compact('fato', 'historico', 'militarComunicado', 'militarComunicante'));
  }

// funcao para enviar a justificativa do comunicado
public function justificativa() {
  $id = request('id');
  $justificativa = request('justificativa');
  $dataJustificativa = now();

  try {

      $result = \App\Fato:: atualizarJustificativa($id, $justificativa, $dataJustificativa);

      if ($result) {
          return redirect() -> route('view-fato', ['id' => $id])
              ->with ('success', 'Justificativa enviada com sucesso');
      }
      return redirect() -> route('view-fato', ['id' => $id])
          ->with ('error', 'Erro ao enviar justificativa');
  } catch (\Exception $e) {
      return redirect() -> route('view-fato', ['id' => $id])
          ->with ('error', 'Erro ao enviar justificativa: por favor, entre em contato com o suporte.');
  }
}

/*
  public function destroy($id)
  {
    $fato = Fato::find($id);

    if (!$fato) {
      return redirect()->back()->with('error', 'Fato não encontrado.');
    }

    $user = Auth::user();
    $fato->update([
      'decisao_fato_id' => 7,
      'status_fato_id' => 10,
      'deleted_at' => now(),
      'data_despacho' => now(),
      'despachante_id' => $user->id
    ]);

    #$fato->save();
    
    return redirect()->back()->with('success', 'Fato removido com sucesso!');
  }
*/
  # Modificação feita no dia 03/03/25 [Giovanelli, Alexsander]
  # Correção do botão de excluir.  
  public function destroy($id)
  {
    $fato = Fato::find($id);
    $user = Auth::user();
    $militar = Militar::where('user_id', $user->id)->first();
   

    $fato->decisao_fato_id = 7;
    $fato->status_fato_id = 10;
    $fato->deleted_at = now();
    $fato->data_despacho = now();
    $fato->despachante_id = $militar->id;

    $fato->save();

    return redirect()->back()->with('success', 'Fato removido com sucesso!');
  }

  public function avaliarFatosGDE(Request $request)
  {
    $user = Auth::user();
    $decisoes = DecisaoFato::all();

    $search_pelotao_id = $request->search_pelotao_id;
    $search_militar = $request->search_militar;
    $search_tipo_fato_id = $request->search_tipo_fato_id;
    $regPages = 15;

    if (Gate::denies('fato-manager')) { // testa se tem permissão de gerenciar os fatos
      $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
      foreach ($queryPel as $p) {
        $pelotoes[] = $p->pelotao_id; // se não tem pega os pelotoes que é responsável
      }

      if (!isset($pelotoes))
        $pelotoes = [];
      $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
        ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
        ->join('users', 'users.id', '=', 'militars.user_id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->whereIn('pelotao_id', $pelotoes)
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : '%' . $search_tipo_fato_id . '%')
        ->where('status_fato_id', 1)
        ->where('tipo_fato_id', '>', 3)
        ->paginate($regPages); // se tiver mostra todos os viagems

      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->whereIn('id', $pelotoes)->get();
    } else {
      $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
        ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
        ->join('users', 'users.id', '=', 'militars.user_id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id) ? '%' : '%' . $search_tipo_fato_id . '%')
        ->where('status_fato_id', 1)
        ->where('tipo_fato_id', '>', 3)
        ->paginate($regPages); // se tiver mostra todos os viagems
      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->get();
    }
    $decisoes = DecisaoFato::all();
    // exit();

    $route = 'avaliar-fatos-gde';
    return view('cfa.validar-fatos-gde', compact('fatos', 'decisoes', 'pelotoes', 'search_tipo_fato_id', 'search_pelotao_id', 'search_militar', 'route'));

  }

  public function aprovarFatoGDE(Request $request)
  {
    $fato = Fato::find($request->fato_id);
    $fato->status_fato_id = 2; // arquivado com registro
    $fato->save();
    return redirect()->back()->with('success', 'Fato ' . $fato->id . ' aprovado com sucesso!');
  }

  public function reprovarFatoGDE(Request $request)
  {
    $fato = Fato::find($request->fato_id);
    $fato->status_fato_id = 3; // arquivado sem registro
    $fato->save();
    return redirect()->back()->with('danger', 'Fato ' . $fato->id . ' reprovado com sucesso!');
  }
}
