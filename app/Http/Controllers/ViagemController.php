<?php

namespace App\Http\Controllers;
use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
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

        /*
         * Seleciona o curso que o militar está ligado, se não estiver ligado a
         * nenhum curso mostra o formulario para selecionar o curso desejado.
        */
        
        $rota = 'viagens';
        $user = Auth::user();
        
        if ($user->militar != null && $user->militar->curso_id != null) { 
        /*
         * Para liberar acesso a todos os cursos o militar nao deve estar ligado a
         * nenhum curso, ou seja, na tabela militar coluna curso_id = null. 
        */

            $curso = $user->militar->curso_id;
        } else {
            $curso = $request->curso;
        }
        if ($curso == null) {
            return view('util/curso_select', compact('rota'));
        }

        if (Gate::denies('validar-viagem')) {
            $viagens = Viagem::orderBy('data_ida', 'desc')
                ->where('militar_id', Auth::user()->militar->id)
                ->get();

            return view('viagens.index', compact('viagens'));
        
        } elseif (Gate::allows('super-user')) {
            $viagens = Viagem::join(
                'militars', 
                'militars.id', 
                'viagems.militar_id'
            )
            ->where('militars.curso_id', $curso)
            ->select('viagems.id as v_id', 'viagems.*')
            ->orderBy('viagems.created_at', 'desc')
            ->get();

            return view('viagens.despachadas', compact('viagens'));

        }

        $viagens = Viagem::join(
            'militars', 
            'militars.id', 
            'viagems.militar_id'
        )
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
    
        /**
         * Seleciona o curso que o militar está ligado, se não estiver ligado a
         * nenhum curso mostra o formulario para selecionar o curso desejado.
         */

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
    $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->get();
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
    $regPages = 20;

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

      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')
        ->where('militars.curso_id', $curso)->whereIn('id', $pelotoes)->get();


    } else {
      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', $curso)->get();
      $viagens = Viagem::selectRaw('viagems.id, viagems.militar_id, viagems.status_viagem_id, viagems.data_ida, viagems.data_volta, destino')
        ->join('militars', 'viagems.militar_id', '=', 'militars.id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->where('status_viagem_id', 1)
        ->join('users', 'users.id', 'militars.user_id')
        ->where('militars.curso_id', $curso)
        ->where('militars.pelotao_id', 'like', empty($search_pelotao_id) ? '%' : $search_pelotao_id)
        ->where('users.nome', 'like', empty($search_militar) ? '%' : '%' . $search_militar . '%')
        ->paginate($regPages); // se tiver mostra todas as viagems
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
        if (Gate::denies('validar-viagem')) abort(403);
        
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
            Sua <a target=\"_black\" href=\"" . 
            route('viagem', $v->id) . 
            "\">solicitação</a> de viagem foi autorizada,  pelo " . 
            $user->militar->pgrad->sigla . 
            " PM " . 
            $user->nome . 
            ', em ' . 
            $v->data_despacho->format('d/m/Y H:i') . 
            "</a>
        ";

        $msg->save();
        
        return redirect()->back()
            ->with(
                'success', 
                'Solicitação de viagem <strong>Aprovada</strong> com sucesso!'
            );
    }

    public function aprovarComObservacao(Request $request, $id)
    {
        if (Gate::denies('validar-viagem')) abort(403);
        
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
        $msg->texto = "
            Sua <a target=\"_black\" href=\"" . 
            route('viagem', $v->id) . 
            "\">solicitação</a> de viagem foi autorizada,  pelo " 
            . $user->militar->pgrad->sigla . 
            " PM " . 
            $user->nome . 
            ', em ' . 
            $v->data_despacho->format('d/m/Y H:i') . 
            "</a><br><br>Obs: " . 
            $obs;
        
        $msg->save();
        
        return response()->json($msg, 200);
    }

    public function reprovar($id)
    {
        if (Gate::denies('validar-viagem')) abort(403);
        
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
            Sua <a target=\"_black\" href=\"" . 
            route('viagem', $v->id) . 
            "\">solicitação</a> de viagem foi negada,  pelo " . 
            $user->militar->pgrad->sigla . 
            " PM " . 
            $user->nome . 
            ', em ' . 
            $v->data_despacho->format('d/m/Y H:i') . 
            "</a>
        ";
        $msg->save();
        return redirect()->back()
            ->with(
                'danger', 
                'Solicitação de Viagem <strong>reprovada</strong> com sucesso!'
            );
    }

  // -------------  TESTAR ESTA FUNÇÃO  -----------------------
  // public function reprovarComObservacao(Request $request, $id)
  // {
  //   if (Gate::denies('validar-viagem')) {
  //     abort(403);
  //   }
  //   $user = Auth::user();
  //   $v = Viagem::find($id);
  //   $v->status_viagem_id = 9; //não autorizada
  //   $v->despachante_id = $user->militar->id;
  //   $v->data_despacho = now();
  //   $v->save();
  //   $msg = new Mensagem();
  //   $msg->destinatario_id = $v->militar_id;
  //   $msg->remetente_id = $user->militar->id;
  //   $msg->assunto = "Autorização de viagem";
  //   $msg->texto = "
  //     Sua <a target=\"_black\" href=\"" . route('viagem', $v->id) . "\">solicitação</a> de viagem foi negada,  pelo " . $user->militar->pgrad->sigla . " PM " . $user->nome . ', em ' . $v->data_despacho->format('d/m/Y H:i') . "</a>
  //     <br><br>Obs: " . $obs;
  //   $msg->save();
  //   return response()->json($msg, 200);
  // }

    public function excluir($id)
    {
        $user = Auth::user();
        $v = Viagem::find($id);
        
        if ($user->militar->id != $v->militar_id) abort(403);
        
        $v->delete();
        
        return redirect()->route('viagens')
            ->with('success', 'Viagem excluida com sucesso!');
    }

    public function desistir($id)
    {
        $user = Auth::user();
        $v = Viagem::find($id);
        
        if ($user->militar->id != $v->militar_id) abort(403);
        
        $v->status_viagem_id = 5;
        $msg = new Mensagem();
        $msg->destinatario_id = $v->despachante_id;
        $msg->remetente_id = $v->militar_id;
        $msg->assunto = "Desistência de viagem";
        
        $msg->texto = "
            A <a target=\"_black\" href=\"" . 
            route('viagem', $v->id) . 
            "\">Viagem</a> solicitada,  pelo " . 
            $v->militar->pgrad->sigla . " PM " . 
            $v->militar->user->nome . 
            ', em ' . 
            $v->created_at->format('d/m/Y H:i') . 
            ", foi cancelada. 
        ";
        
        $msg->save();
        $v->save();
        
        return redirect()->route('viagens')
            ->with('success', 'Viagem cancelada com sucesso!');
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
        return redirect()->route('viagem', $id)
            ->with('success', 'Viagem atualizada com sucesso!');
    }

    public function store_retorno(Request $request, $id)
    {
        $user = Auth::user();
        $v = Viagem::find($id);
        
        if ($user->militar->id != $v->militar_id) abort(403);

        $v->data_retorno_apm = $request->data_retorno;
        $v->hora_retorno_apm = $request->hora_retorno;
        $v->nome_militar_apm = $request->militar_retorno;
        $v->nro_militar_apm = $request->nro_militar_retorno;
        $v->status_viagem_id = 4;
        $v->save();

        return redirect()->route('viagem', $id)
            ->with('success', 'Viagem atualizada com sucesso!');
    }


    private function getDadosViagem($id)
    {
        // Carrega a viagem e a relação com militar
        $viagem = Viagem::with('militar')->find($id);

        if ($viagem && $viagem->militar) {
            return $viagem;
        }

        return null;
    }


    public function getPDF($id)
    {
        $viagem = $this->getDadosViagem($id);
    
        if ($viagem !== null) {
            $pdf = PDF::loadView('pdf.guia_viagem', compact('viagem'));
            return $pdf->stream('guia_viagem.pdf');
        } else {
            abort(404, 'Viagem não encontrada ou não pertence ao pelotão 2');
        }
    }




    public function relatorioViagens(Request $request)
    {
        $user = Auth::user();
        $rota = 'relatorio-negativas';

        if ($user->militar && $user->militar->curso_id) {
            $curso = $user->militar->curso_id;
        } else {
            $curso = $request->curso;
        }

        if (!$curso) {
            return view('util/curso_select', compact('rota'));
        }

        $pelotoes = Pelotao::whereNotNull('c_a_id')->get();

        if ($request->isMethod('post')) {
        
            $request->validate([
                'data_solicitacao_inicial' => 'nullable|date',
                'data_solicitacao_final' => 
                'nullable|date|after_or_equal:data_solicitacao_inicial',
                'data_ida_inicial' => 'nullable|date',
                'data_ida_final' => 'nullable|date|after_or_equal:data_ida_inicial',
            ],
            [
            'data_solicitacao_final.after_or_equal' => 
                'No filtro "DATA DE SOLICITAÇÃO" a "Data Final" dever ser maior ou 
                igual a "Data Inicial"!!!',
            'data_ida_final.after_or_equal' => 'No filtro "DATA DE VIAGEM" a 
                "Data Final" dever ser maior ou igual a "Data Inicial"!!!',
            ]);

        
            $dataSolicitacaoInicial = $request->data_solicitacao_inicial 
                ? Carbon::parse($request->data_solicitacao_inicial)->toDateString() 
                : now()->startOfYear()->toDateString(); // 01/01 do ano corrente

            $dataSolicitacaoFinal = $request->data_solicitacao_final 
                ? Carbon::parse($request->data_solicitacao_final)->toDateString() 
                : now()->toDateString(); // hoje

            $dataIdaInicial = $request->data_ida_inicial 
                ? Carbon::parse($request->data_ida_inicial)->toDateString() 
                : now()->startOfYear()->toDateString(); // 01/01/ano corrente

            $dataIdaFinal = $request->data_ida_final 
                ? Carbon::parse($request->data_ida_final)->toDateString() 
                : now()->endOfYear()->toDateString(); // 31/12/ano corrente

            $baseQuery = Viagem::join('militars', 'viagems.militar_id', '=', 'militars.id')
                ->join('militars as despachantes', 'viagems.despachante_id', '=', 'despachantes.id')
                ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
                ->join('users', 'users.id', '=', 'militars.user_id')
                ->where('militars.curso_id', $curso)
                // ->where('despachante_id', Auth::user()->militar->id) // descomente se for usar
                ->when($request->input_name, function ($q, $v) {
                    return $q->where('militars.nome_completo', 'like', "%{$v}%");
                })
                ->when($request->input_num_pm, function ($q, $v) {
                    return $q->where('users.nro_policia', $v);
                })
                ->when($request->select_pelotao, function ($q, $v) {
                    return $q->where('militars.pelotao_id', $v);
                })
                // Filtros por data de solicitação
                ->whereDate('viagems.created_at', '>=', $dataSolicitacaoInicial)
                ->whereDate('viagems.created_at', '<=', $dataSolicitacaoFinal)
                // Filtros por data de ida
                ->whereDate('viagems.data_ida', '>=', $dataIdaInicial)
                ->whereDate('viagems.data_ida', '<=', $dataIdaFinal)
                // Filtro por status via switches
                ->when(
                    $request->switch_viagens_pendentes === 'true' ||
                    $request->switch_viagens_aprovadas === 'true' ||
                    $request->switch_viagens_rejeitadas === 'true',
                    function ($q) use ($request) {
                        $statusSelecionados = [];

                        if ($request->switch_viagens_pendentes === 'true') {
                            $statusSelecionados[] = 1;
                        }
                        if ($request->switch_viagens_aprovadas === 'true') {
                            $statusSelecionados[] = 2;
                        }
                        if ($request->switch_viagens_rejeitadas === 'true') {
                            $statusSelecionados[] = 9;
                        }

                        // Aplica filtro apenas se houver ao menos um status selecionado
                        if (!empty($statusSelecionados)) {
                            $q->whereIn('viagems.status_viagem_id', $statusSelecionados);
                        }
                    }
                );

            $viagens = (clone $baseQuery)
                ->join('users as user_militar', 'user_militar.id', '=', 'militars.user_id')
                ->join('users as user_despachante', 'user_despachante.id', '=', 'despachantes.user_id')
                ->join('pgrads as pgrad_militar', 'pgrad_militar.id', '=', 'militars.pgrad_id')
                ->join('pgrads as pgrad_despachante', 'pgrad_despachante.id', '=', 'despachantes.pgrad_id')
                ->select(
                    'viagems.id as v_id',
                    'viagems.*',
                    'user_militar.nome as militar_nome',
                    'pgrad_militar.sigla as pgrad_solicitante',
                    'user_despachante.nome as despachante_nome',
                    'pgrad_despachante.sigla as pgrad_despachante',
                    'pelotaos.titulo as pelotao_titulo'
                )
                ->orderBy('pelotaos.titulo')
                ->orderBy('militars.nome_completo')
                ->orderBy('viagems.status_viagem_id')
                ->orderByDesc('viagems.created_at')
                ->get();
                
            $totais = (clone $baseQuery)
                ->select('viagems.status_viagem_id', DB::raw('count(*) as total'))
                ->groupBy('viagems.status_viagem_id')
                ->pluck('total', 'status_viagem_id');
            

            $aprovadas = $totais[2] ?? 0;
            $rejeitadas = $totais[9] ?? 0;
            $canceladas = $totais[5] ?? 0;

            // dd($viagens->toArray());

        
            return view('relatorios.relatorio-viagens', [
                'data_solicitacao_inicial' => $request->data_solicitacao_inicial,
                'data_solicitacao_final' => $request->data_solicitacao_final,
                'data_ida_inicial' => $request->data_ida_inicial,
                'data_ida_final' => $request->data_ida_final,
                'pelotoes' => $pelotoes,
                'switch_viagens_pendentes' => $request->switch_viagens_pendentes ?? 'false',
                'switch_viagens_aprovadas' => $request->switch_viagens_aprovadas ?? 'false',
                'switch_viagens_rejeitadas' => $request->switch_viagens_rejeitadas ?? 'false',
                'input_name' => $request->input_name,
                'input_num_pm' => $request->input_num_pm,
                'select_pelotao' => $request->select_pelotao,
                'viagens' => $viagens,
                'viagens_aprovadas' => $aprovadas,
                'viagens_rejeitadas' => $rejeitadas,
                'viagens_canceladas' => $canceladas
            ]);
        }

        return view(
            'relatorios.relatorio-viagens', 
            [
                'pelotoes' => $pelotoes, 
                'viagens' => collect(),  
                'viagens_aprovadas' => 0,
                'viagens_rejeitadas' => 0,
                'viagens_canceladas' => 0
            ]
        );
    }


}

