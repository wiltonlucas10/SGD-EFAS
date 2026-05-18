<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Aac;
use App\Militar;
use App\User;
use App\MatriculaAac;
use App\Pelotao;
use App\Fato;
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
      ;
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

        // \Log::info('CSV Gerado com', ['linhas' => count($listaSaldo)]);
        // \Log::info('Curso informado:', ['curso' => $request->curso]);


        rewind($arquivo);
        $conteudo = stream_get_contents($arquivo);
        fclose($arquivo);

        $nomeArquivo = 'relatorio_saldo_CFS_2025_' . $data_final->format('Ymd') . '.csv';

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
    $dados['fatos'] = $militar->fatos
      ->where('status_fato_id', '<>', 3)
      ->where('data_hora', '>', $data_inicio)
      ->where('data_hora', '<', $data_final);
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
    ;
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

  public function pdf_cfas_sargentos(Request $request)
  {
    $monitor = Militar::find($request->monitor);
    $data_inicio = $request->data_inicio;
    $data_final = $request->data_final;
    echo $data_inicio . " " . $data_final . " ";
    // exit();
    $pdf = \PDF::loadView('pdf.cfas_sargentos', compact('monitor', 'data_inicio', 'data_final'));
    return $pdf->stream();
  }

}