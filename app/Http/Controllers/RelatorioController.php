<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
use App\Aac;
use App\Militar;
use App\User;
use App\MatriculaAac;
use App\Pelotao;
use App\Viagem;
use App\Fato;
use App\TipoFato;
use App\StatusFato;
use Carbon\Carbon;

class RelatorioController extends Controller
{
  public function index()
  {
    // $pdf = \App::make('dompdf.wrapper');
    // $pdf->loadHTML('<h1>Test</h1><br><h2>teste</h2>');
    // return $pdf->stream();
    $data = [];
    $pdf = \PDF::loadView('pdf.aac', $data);
    return $pdf->stream();
    // return $pdf->download('modelo.pdf');
  }

  private function geraRelatorioPositivas(Request $request)
  {
    if (isset($request->data_inicio)) {
      $data_inicio = $request->data_inicio;
    } else {
      $data_inicio = $data_inicio = '2023-12-13';
    }

    if (isset($request->data_final)) {
      $data_final = $request->data_final;
    } else {
      $data_final = date('Y-m-d');
    }

    if (isset($request->limit)) {
      $limit = $request->limit;
    } else {
      $limit = null;
    }

    if (isset($request->pelotao_id)) {
      $pelotao_id = $request->pelotao_id;
    } else {
      $pelotao_id = null;
    }

    $discentes = Militar::selectRaw('
          militars.id,
          militars.nome_completo,
          militars.user_id,
          users.nome,
          pgrads.sigla,
          militars.pelotao_id,
          (SELECT COUNT(f.id) FROM fatos as f WHERE tipo_fato_id = 1 AND f.comunicado_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.decisao_fato_id <> 7 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '"  ) as \'positivas\',
          (SELECT COUNT(f.id) FROM fatos as f WHERE tipo_fato_id = 2 AND f.comunicado_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.decisao_fato_id <> 7 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '") as \'negativas\',
          (SELECT COUNT(f.id) FROM fatos as f LEFT JOIN matricula_aacs ON f.id = matricula_aacs.fato_id WHERE matricula_aacs.id is not null AND tipo_fato_id = 2 AND f.comunicado_id = militars.id AND f.status_fato_id = 6 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '") as \'aac_paga\',
          (SELECT COUNT(f.id) FROM fatos as f LEFT JOIN matricula_aacs ON f.id = matricula_aacs.fato_id WHERE matricula_aacs.id is null AND tipo_fato_id = 2 AND f.comunicado_id = militars.id AND f.status_fato_id = 6 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '") as \'aac_devendo\'
        ')
      ->join('users', 'users.id', '=', 'militars.user_id') //
      ->join('role_user', 'users.id', '=', 'role_user.user_id') //
      ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id') //
      ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id') //empty($search_militar)?'%': '%'.$search_militar.'%'
      ->where('militars.pelotao_id', 'like', empty($pelotao_id) ? '%' : $pelotao_id)
      ->where('militars.curso_id', $request->curso)
      ->where('role_id', 1)
      ->orderBy('positivas', 'desc')
      ->orderBy('negativas', 'asc');

    if ($limit != null) {
      $discentes = $discentes->limit($limit);
    }
    $discentes = $discentes->get();
    $count = 1;
    $dados['discentes'] = $discentes;
    $dados['count'] = $count;
    $dados['data_inicio'] = $data_inicio;
    $dados['data_final'] = $data_final;
    $dados['limit'] = $limit;
    $dados['pelotao_id'] = $pelotao_id;
    $dados['total_positivas'] = 0;
    $dados['total_negativas'] = 0;
    foreach ($discentes as $d) {
      $dados['total_positivas'] += $d->positivas;
      $dados['total_negativas'] += $d->negativas;
    }
    return $dados;
  }

  public function positivas(Request $request)
  {
    // Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $user = Auth::user();
    $rota = 'relatorio-positivas';
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }
    $request->curso = $curso;
    
    $dados = $this->geraRelatorioPositivas($request);
    $discentes = $dados['discentes'];

    // Ordena os discentes pelo saldo
    $dadosSaldo = $this->ordenarDiscentesPorSaldo((object)$dados);
    $listaSaldo = $dadosSaldo->discentes;

    $total_positivas = $dados['total_positivas'];
    $total_negativas = $dados['total_negativas'];
    $count = $dados['count'];
    $data_inicio = $dados['data_inicio'];
    $data_final = $dados['data_final'];
    $limit = $dados['limit'];
    $pelotao_id = $dados['pelotao_id'];
    $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', $curso)->get();
    return view('relatorios.positivas', compact('discentes', 'count', 'data_inicio', 'data_final', 'limit', 'pelotoes', 'pelotao_id', 'total_positivas', 'total_negativas', 'curso', 'listaSaldo'));
  }

    public function ordenarDiscentesPorSaldo($dados)
    {
        $discentes = collect($dados->discentes)->map(function ($item) {
            $item->saldo = $item->positivas - $item->negativas;
            return $item;
        });

        $sorted = $discentes->sort(function ($a, $b) {
            // Primeiro compara saldo, descrescente
            if ($a->saldo === $b->saldo) {
                // Se saldo empatado, compara positivas, descrescente
                return $b->positivas <=> $a->positivas;
            }
            return $b->saldo <=> $a->saldo;
        })->values();

        $dados->discentes = $sorted;

        return $dados;
    }

    public function geraCsvOrdanadoPorSaldo(Request $request)
    {
        $user = Auth::user();
        $rota = 'relatorio-positivas';
        if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
          $curso = $user->militar->curso_id;
        } else {
          $curso = $request->curso;
        }
        if ($curso == null) {
          return view('util/curso_select', compact('rota'));
        }
        $request->curso = $curso;
   
        $dados = $this->geraRelatorioPositivas($request);
        
        $discentes = $dados['discentes'];
        $dadosSaldo = $this->ordenarDiscentesPorSaldo((object)$dados);
        $listaSaldo = $dadosSaldo->discentes;
        $data_final = new Carbon($dados['data_final']);

        // Cabeçalho do CSV
        $cabecalho = [
            'Nome do Discente',
            'Pelotão', 
            'Total Positivas', 
            'Total Negativas', 
            'Saldo'
        ];

        // Geração do CSV
        $arquivo = fopen('php://temp', 'r+');
        fputcsv($arquivo, $cabecalho, ';'); // separador ;

        foreach ($listaSaldo as $d) {
            fputcsv($arquivo, [
                $d->nome_completo ?? '',
                $d->pelotao->titulo ?? '',
                $d->positivas ?? 0,
                $d->negativas ?? 0,
                $d->saldo?? 0,
            ], ';');
        }

        rewind($arquivo);
        $conteudo = stream_get_contents($arquivo);
        fclose($arquivo);

        $nomeArquivo = 'relatorio_saldo_CFS' . $data_final->format('Ymd') . '.csv';

        return Response::make($conteudo, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$nomeArquivo\"",
        ]);
    }

 

  public function pdf_positivas(Request $request)
  {
    // Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $user = Auth::user();
    $rota = 'relatorio-positivas';
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }
    $request->curso = $curso;
    
    $dados = $this->geraRelatorioPositivas($request);
    $discentes = $dados['discentes'];

    // Ordena os discentes pelo saldo
    $dadosSaldo = $this->ordenarDiscentesPorSaldo((object)$dados);
    $listaSaldo = $dadosSaldo->discentes;

    $total_positivas = $dados['total_positivas'];
    $total_negativas = $dados['total_negativas'];
    $count = $dados['count'];
    $countt = 1;
    $data_inicio = new Carbon($dados['data_inicio']);
    $data_final = new Carbon($dados['data_final']);
    $limit = $dados['limit'];
    $pdf = \PDF::loadView('pdf.relatorio-positivas', compact('discentes', 'count', 'data_inicio', 'data_final', 'limit', 'total_positivas', 'total_negativas', 'listaSaldo', 'countt'));
    return $pdf->stream();
  }

  private function geraRelatorioNegativas(Request $request)
  {
    if (isset($request->data_inicio)) {
      $data_inicio = $request->data_inicio;
    } else {
      $data_inicio = '2023-12-13';
    }

    if (isset($request->data_final)) {
      $data_final = $request->data_final;
    } else {
      $data_final = date('Y-m-d');
    }

    if (isset($request->limit)) {
      $limit = $request->limit;
    } else {
      $limit = null;
    }


    if (isset($request->pelotao_id)) {
      $pelotao_id = $request->pelotao_id;
    } else {
      $pelotao_id = null;
    }

    $discentes = Militar::selectRaw('
          militars.id,
          militars.nome_completo,
          militars.user_id,
          users.nome,
          pgrads.sigla,
          militars.pelotao_id,
          (SELECT COUNT(id) FROM fatos as f WHERE tipo_fato_id = 1 AND f.comunicado_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '"  ) as \'positivas\',
          (SELECT COUNT(id) FROM fatos as f WHERE tipo_fato_id = 2 AND f.comunicado_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '") as \'negativas\',
          (SELECT COUNT(f.id) FROM fatos as f LEFT JOIN matricula_aacs ON f.id = matricula_aacs.fato_id WHERE matricula_aacs.id is not null AND tipo_fato_id = 2 AND f.comunicado_id = militars.id AND f.status_fato_id = 6 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '") as \'aac_paga\',
          (SELECT COUNT(f.id) FROM fatos as f LEFT JOIN matricula_aacs ON f.id = matricula_aacs.fato_id WHERE matricula_aacs.id is null AND tipo_fato_id = 2 AND f.comunicado_id = militars.id AND f.status_fato_id = 6 AND f.data_hora > "' . $data_inicio . '" AND f.data_hora < "' . $data_final . '") as \'aac_devendo\'
      ')
      ->join('users', 'users.id', '=', 'militars.user_id') //
      ->join('role_user', 'users.id', '=', 'role_user.user_id') //
      ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id') //
      ->where('militars.pelotao_id', 'like', empty($pelotao_id) ? '%' : $pelotao_id)
      ->where('militars.curso_id', $request->curso)
      ->where('role_id', 1)
      ->orderBy('negativas', 'desc')
      ->orderBy('positivas', 'asc');
    if ($limit != null) {
      $discentes = $discentes->limit($limit);
    }
    $discentes = $discentes->get();
    $count = 1;

    $dados['discentes'] = $discentes;
    $dados['count'] = $count;
    $dados['data_inicio'] = $data_inicio;
    $dados['data_final'] = $data_final;
    $dados['limit'] = $limit;
    $dados['pelotao_id'] = $pelotao_id;
    $dados['total_positivas'] = 0;
    $dados['total_negativas'] = 0;
    $dados['total_aac_paga'] = 0;
    $dados['total_aac_devendo'] = 0;
    foreach ($discentes as $d) {
      $dados['total_positivas'] += $d->positivas;
      $dados['total_negativas'] += $d->negativas;
      $dados['total_aac_paga'] += $d->aac_paga;
      $dados['total_aac_devendo'] += $d->aac_devendo;
    }
    return $dados;
  }

  public function negativas(Request $request)
  {
    // Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $user = Auth::user();
    $rota = 'relatorio-negativas';
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }
    $request->curso = $curso;

    $dados = $this->geraRelatorioNegativas($request);
    $discentes = $dados['discentes'];
    $count = $dados['count'];
    ;
    $data_inicio = $dados['data_inicio'];
    $data_final = $dados['data_final'];
    $limit = $dados['limit'];
    $pelotao_id = $dados['pelotao_id'];
    $total_positivas = $dados['total_positivas'];
    $total_negativas = $dados['total_negativas'];
    $total_aac_paga = $dados['total_aac_paga'];
    $total_aac_devendo = $dados['total_aac_devendo'];
    $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', $curso)->get();
    return view('relatorios.negativas', compact('discentes', 'count', 'data_inicio', 'data_final', 'limit', 'pelotoes', 'pelotao_id', 'total_positivas', 'total_negativas', 'total_aac_paga', 'total_aac_devendo', 'curso'));
  }

    public function geraCsvNegativas(Request $request)
    {
        $user = Auth::user();
        $rota = 'relocê não está passando nenhuma variável para a view relatorio-viagens. Porém, de acordo com o erroatorio-negativas';
        if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
          $curso = $user->militar->curso_id;
        } else {
          $curso = $request->curso;
        }
        if ($curso == null) {
          return view('util/curso_select', compact('rota'));
        }
        $request->curso = $curso;
   
        $dados = $this->geraRelatorioNegativas($request);
        
        $discentes = $dados['discentes'];
        $data_final = new Carbon($dados['data_final']);

        // Cabeçalho do CSV
        $cabecalho = [
            'Nome do Discente',
            'Pelotão', 
            'Total Negativas', 
            'ACAc Paga',
            'ACAc Devendo',
        ];

        // Geração do CSV
        $arquivo = fopen('php://temp', 'r+');
        fputcsv($arquivo, $cabecalho, ';'); // separador ;

        foreach ($discentes as $d) {
            fputcsv($arquivo, [
                $d->nome_completo ?? '',
                $d->pelotao->titulo ?? '',
                $d->negativas ?? 0,
                $d->aac_paga ?? 0,
                $d->aac_devendo?? 0,
            ], ';');
        }

        rewind($arquivo);
        $conteudo = stream_get_contents($arquivo);
        fclose($arquivo);

        $nomeArquivo = 'relatorio_negativas_CFS_2025_' . $data_final->format('Ymd') . '.csv';

        return Response::make($conteudo, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$nomeArquivo\"",
        ]);
    }

  public function pdf_negativas(Request $request)
  {
    // Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $user = Auth::user();
    $rota = 'relatorio-negativas';
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }
    $request->curso = $curso;
    $dados = $this->geraRelatorioNegativas($request);
    $discentes = $dados['discentes'];
    $total_positivas = $dados['total_positivas'];
    $total_negativas = $dados['total_negativas'];
    $count = $dados['count'];
    ;
    $data_inicio = new Carbon($dados['data_inicio']);
    $data_final = new Carbon($dados['data_final']);
    $total_aac_paga = $dados['total_aac_paga'];
    $total_aac_devendo = $dados['total_aac_devendo'];
    $limit = $dados['limit'];
    $pdf = \PDF::loadView('pdf.relatorio-negativas', compact('discentes', 'count', 'data_inicio', 'data_final', 'limit', 'total_positivas', 'total_negativas', 'total_aac_paga', 'total_aac_devendo'));
    return $pdf->stream();
  }

  private function geraRelatorioDiscente(Request $request)
  {
    if (isset($request->data_inicio)) {
      $data_inicio = $request->data_inicio;
    } else {
      $data_inicio = '2023-12-13';
    }

    if (isset($request->data_final)) {
      $data_final = $request->data_final;
    } else {
      $data_final = date('Y-m-d');
    }

    if (isset($request->limit)) {
      $limit = $request->limit;
    } else {
      $limit = null;
    }

    $count = 1;

    $militar = Militar::find($request->militar_id);
    
    $dados['fatos'] = $militar->fatos()
      ->with(['status', 'tipo_fato'])
      ->where('status_fato_id', '<>', 3)
      ->where('data_hora', '>', $data_inicio)
      ->where('data_hora', '<', $data_final)
      ->get();
    
    $dados['discente'] = $militar;
    $dados['count'] = $count;
    $dados['data_inicio'] = $data_inicio;
    $dados['data_final'] = $data_final;
    $dados['limit'] = $limit;
    return $dados;
  }

  public function fatosDicente(Request $request)
  {
    if ($request->nro_policia != null) {
      $user = User::where('nro_policia', $request->nro_policia)->first();
      if ($user == null)
        return redirect()->back()->with('error', 'N° PM não encontrado.');
      $request->militar_id = $user->militar->id;
      $dados = $this->geraRelatorioDiscente($request);
    } else {
      $dados['fatos'] = [];
      $dados['discente'] = null;
      $dados['count'] = 0;
      $dados['data_inicio'] = '2023-12-13';
      $dados['data_final'] = date('Y-m-d');
      $dados['limit'] = null;
    }
    $discente = $dados['discente'];
    $count = $dados['count'];
    $data_inicio = $dados['data_inicio'];
    $data_final = $dados['data_final'];
    
    $fatos = $dados['fatos'];
    
    $limit = $dados['limit'];

    return view('relatorios.fatos-academicos-discente', compact('discente', 'fatos', 'count', 'data_inicio', 'data_final', 'limit'));
  }

  public function pdf_fatos_discente(Request $request)
  {
    if ($request->nro_policia != null) {
      $user = User::where('nro_policia', $request->nro_policia)->first();
      if ($user == null)
        return redirect()->back()->with('error', 'N° PM não encontrado.');
      $request->militar_id = $user->militar->id;
      $dados = $this->geraRelatorioDiscente($request);
    } else {
      $dados['fatos'] = [];
      $dados['discente'] = null;
      $dados['count'] = 0;
      $dados['data_inicio'] = '2023-12-13';
      $dados['data_final'] = date('Y-m-d');
      $dados['limit'] = null;
    }
    $discente = $dados['discente'];
    $count = $dados['count'];
    ;
    $data_inicio = new Carbon($dados['data_inicio']);
    $data_final = new Carbon($dados['data_final']);
    $fatos = $dados['fatos'];
    $limit = $dados['limit'];

    $pdf = \PDF::loadView('pdf.fatos-discente', compact('discente', 'count', 'fatos', 'data_inicio', 'data_final', 'limit'));
    return $pdf->stream();
  }

  public function fatosTurma(Request $request)
  {
    // code...
  }

  public function monitores(Request $request)
  {
    if ($request->data_inicio != null) {
      $data_inicio = $request->data_inicio;
    } else {
      $data_inicio = '2023-12-13';
    }
    if (isset($request->data_final)) {
      $data_final = $request->data_final;
    } else {
      $data_final = date('Y-m-d');
    }
    $monitores = User::selectRaw('
          users.id,
          users.nome,
          pgrads.sigla
        ')
      ->join('role_user', 'users.id', '=', 'role_user.user_id') //
      ->join('militars', 'users.id', '=', 'militars.user_id') //
      ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id') //
      ->where('role_id', 6)->orderBy('nome', 'desc')->get();

    if ($request->id_monitor != null) {
      $monitor = Militar::where('user_id', $request->id_monitor)->first();
    } else {
      $monitor = null;
    }

    $discentes = [];
    return view('relatorios.monitores', compact('monitor', 'monitores', 'discentes', 'data_final', 'data_inicio'));
  }



  public function monitores_detalhado(Request $request)
  {
    if ($request->data_inicio != null) {
      $data_inicio = $request->data_inicio;
    } else {
      $data_inicio = '2023-12-13';
    }
    if (isset($request->data_final)) {
      $data_final = $request->data_final;
    } else {
      $data_final = date('Y-m-d');
    }

    $monitor = Militar::find($request->monitor);
    $pelotao = Pelotao::find($request->pelotao);
    $discentes = Militar::where('pelotao_id', $request->pelotao)->get();
    foreach ($discentes as $d) {
      $d->positivas = Fato::where('comunicante_id', $request->monitor)
        ->where('comunicado_id', $d->id)
        ->where('tipo_fato_id', 1)
        ->where('status_fato_id', 2)
        ->where('data_hora', '>', $data_inicio)
        ->where('data_hora', '<', $data_final)
        ->count();
      $d->negativas = Fato::where('comunicante_id', $request->monitor)
        ->where('comunicado_id', $d->id)
        ->where('tipo_fato_id', 2)
        ->where('status_fato_id', '<>', 3)
        ->where('data_hora', '>', $data_inicio)
        ->where('data_hora', '<', $data_final)
        ->count();
    }
    return view('relatorios.monitor-pelotao-detalhado', compact('monitor', 'pelotao', 'discentes', 'data_final', 'data_inicio'));
  }


    
    public function pdfRelatorioCfasMonitorPelotao(Request $request)
    {
        // $data_inicio = $request->input('data_inicio');
        // $data_final = $request->input('data_final');
        // $monitorId = $request->input('monitor');

        // $monitor = \App\Militar::with(['pgrad', 'user'])->findOrFail($monitorId);

        // $discentes = Militar::where('pelotao_id', $request->pelotao)->get();
        // foreach ($discentes as $d) {
        //     $d->positivas = Fato::where('comunicante_id', $request->monitor)
        //         ->where('comunicado_id', $d->id)
        //         ->where('tipo_fato_id', 1)
        //         ->where('status_fato_id', 2)
        //         ->where('data_hora', '>', $data_inicio)
        //         ->where('data_hora', '<', $data_final)
        //         ->count();
        //     $d->negativas = Fato::where('comunicante_id', $request->monitor)
        //         ->where('comunicado_id', $d->id)
        //         ->where('tipo_fato_id', 2)
        //         ->where('status_fato_id', '<>', 3)
        //         ->where('data_hora', '>', $data_inicio)
        //         ->where('data_hora', '<', $data_final)
        //         ->count();
        // }


        $data_inicio = $request->input('data_inicio');
        $data_final = $request->input('data_final');
        $monitorId  = $request->input('monitor');
        $pelotaoId  = $request->input('pelotao');

        // Monitor
        $monitor = \App\Militar::with(['pgrad', 'user'])->findOrFail($monitorId);

        // Discentes do pelotão
        $discentes = \App\Militar::with(['user', 'pgrad'])
            ->where('pelotao_id', $pelotaoId)
            ->get();

        // Contagem de positivas agrupada por comunicado_id
        $positivas = \App\Fato::select('comunicado_id', DB::raw('COUNT(*) as total'))
            ->where('comunicante_id', $monitorId)
            ->where('tipo_fato_id', 1)
            ->where('status_fato_id', 2)
            ->whereBetween('data_hora', [$data_inicio, $data_final])
            ->groupBy('comunicado_id')
            ->pluck('total', 'comunicado_id')
            ->toArray(); // <-- transforma em array para o foreach

        $negativas = \App\Fato::select('comunicado_id', DB::raw('COUNT(*) as total'))
            ->where('comunicante_id', $monitorId)
            ->where('tipo_fato_id', 2)
            ->where('status_fato_id', '<>', 3)
            ->whereBetween('data_hora', [$data_inicio, $data_final])
            ->groupBy('comunicado_id')
            ->pluck('total', 'comunicado_id')
            ->toArray(); // <-- idem


        // Atribui os valores a cada discente
        foreach ($discentes as $d) {
            $d->setAttribute('positivas', $positivas[$d->id] ?? 0);
            $d->setAttribute('negativas', $negativas[$d->id] ?? 0);
        }

        $discenteIds = $discentes->pluck('id')->toArray(); // pega IDs dos discentes do pelotão

        // Somar apenas as positivas dos militares do pelotão
        $total_positivas = 0;
        foreach ($discenteIds as $id) {
            $total_positivas += $positivas[$id] ?? 0;
        }

        // Somar apenas as negativas dos militares do pelotão
        $total_negativas = 0;
        foreach ($discenteIds as $id) {
            $total_negativas += $negativas[$id] ?? 0;
        }

        $pelotao_titulo = Pelotao::getTituloById($pelotaoId);



        $pdf = Pdf::loadView('pdf.pdf_relatorio_cfas_monitor_pelotao', compact(
            'monitor',
            'data_inicio',
            'data_final',
            'discentes',
            'total_positivas',
            'total_negativas',
            'pelotao_titulo'
        ));

        return $pdf->stream('relatorio_cfas_monitor_pelotao.pdf');
    }



    public function pdf_cfas_sargentos(Request $request)
    {
        $monitor = Militar::find($request->monitor);
        $data_inicio = $request->data_inicio;
        $data_final = $request->data_final;
        $pdf = PDF::loadView(
            'pdf.cfas_sargentos', 
            compact('monitor', 'data_inicio', 'data_final')
        );
        // return $pdf->stream();
        return $pdf->stream("cfas_sargentos_{$data_inicio}_{$data_final}.pdf", [
            'Content-Type' => 'application/pdf'
        ]);
    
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

            session(['dados_filtrados_viagens' => $viagens]);
                
            $totais = (clone $baseQuery)
                ->select('viagems.status_viagem_id', DB::raw('count(*) as total'))
                ->groupBy('viagems.status_viagem_id')
                ->pluck('total', 'status_viagem_id');
            

            $pendentes = $totais[1] ?? 0;
            $aprovadas = $totais[2] ?? 0;
            $canceladas = $totais[5] ?? 0;
            $rejeitadas = $totais[9] ?? 0;
            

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
                'viagens_pendentes' => $pendentes,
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
                'viagens_pendentes' => 0,  
                'viagens_aprovadas' => 0,
                'viagens_rejeitadas' => 0,
                'viagens_canceladas' => 0
            ]
        );
    }

    public function geraCsvViagens(Request $request)
    {
        $user = Auth::user();
        $rota = 'relatorio-positivas';
        if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
          $curso = $user->militar->curso_id;
        } else {
          $curso = $request->curso;
        }
        if ($curso == null) {
          return view('util/curso_select', compact('rota'));
        }
        $request->curso = $curso;

        $viagens = session('dados_filtrados_viagens');

        if (!$viagens || count($viagens) === 0) {
            return redirect()->back()->with('error', 'Nenhum dado disponível para exportar.');
        }

        $arquivo = fopen('php://temp', 'r+');

        // Cabeçalho do CSV
        fputcsv(
            $arquivo, 
            [
                'SOLICITANTE', 
                'PELOTÃO', 
                'DATA_SOLICITAÇÃO', 
                'DATA_IDA',
                'RETORNO',
                'DESTINO',
                'DESPACHANTE',
                'DATA_DESPACHO',
                'STATUS'
            ], 
            ';'
        );

        foreach ($viagens as $viagem) {
            $militar_solicitante = 
                $viagem->pgrad_solicitante . ' ' . $viagem->militar_nome;

            $militar_despachante = 
                $viagem->pgrad_despachante . ' ' . $viagem->despachante_nome;

            switch ($viagem->status_viagem_id) {
                case 1:
                    $status_viagem = 'Pendente';
                    break;
                case 2:
                    $status_viagem = 'Aprovada';
                    break;
                case 5:
                    $status_viagem = 'Cancelada';
                    break;
                default:
                    $status_viagem = 'Rejeitada';
                    break;
            }

            fputcsv($arquivo, [
                mb_strtoupper($militar_solicitante, 'UTF-8'),
                mb_strtoupper($viagem->pelotao_titulo ?? '', 'UTF-8'),
                mb_strtoupper($viagem->created_at ? $viagem->created_at->format('d/m/Y') : '', 'UTF-8'),
                mb_strtoupper($viagem->data_ida ? $viagem->data_ida->format('d/m/Y') : '', 'UTF-8'),
                mb_strtoupper($viagem->data_volta ? $viagem->data_volta->format('d/m/Y') : '', 'UTF-8'),
                mb_strtoupper($viagem->destino ?? '', 'UTF-8'),
                mb_strtoupper($militar_despachante, 'UTF-8'),
                mb_strtoupper($viagem->data_despacho ? $viagem->data_despacho->format('d/m/Y') : '', 'UTF-8'),
                mb_strtoupper($status_viagem, 'UTF-8')
            ], ';');
        }

        rewind($arquivo);
        $conteudo = stream_get_contents($arquivo);
        fclose($arquivo);

        $nomeArquivo = 'relatorio_viagens_CFS_' . now()->format('dmY_H:i') . '.csv';

        return Response::make($conteudo, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$nomeArquivo\"",
        ]);
    }

    public function gera_pdf_viagens(Request $request)
    {
        $user = Auth::user();
        $rota = 'relatorio-positivas';
        if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
          $curso = $user->militar->curso_id;
        } else {
          $curso = $request->curso;
        }
        if ($curso == null) {
          return view('util/curso_select', compact('rota'));
        }
        $request->curso = $curso;


        $viagens = session('dados_filtrados_viagens');
        $count = is_array($viagens) ? count($viagens) : ($viagens->count() ?? 0);
        $limite = 300;

        if ($count > $limite) {
            return back()->withErrors("O relatório possui $count registros, que excedem o limite máximo de $limite para geração de PDF. Por favor, aplique filtros para reduzir o volume de dados.");
        }

        $countt = 1;
        $pdf = PDF::loadView('pdf.pdf_relatorio_viagens', compact('viagens', 'countt', 'count'));
        return $pdf->stream();

    }



}