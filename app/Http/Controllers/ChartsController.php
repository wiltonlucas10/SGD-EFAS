<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Pelotao;
use App\Fato;

class ChartsController extends Controller
{
    public function byMonitores(Request $request)
    {
      $user = Auth::user();
      $curso = is_null($user->militar)?null:$user->militar->curso_id;

      $limit = 15;

      $monitores = User::selectRaw('
          users.nome,
          pgrads.sigla,
          (SELECT COUNT(id) FROM fatos as f WHERE tipo_fato_id = 1 AND f.comunicante_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3) as \'positivas\',
          (SELECT COUNT(id) FROM fatos as f WHERE tipo_fato_id = 2 AND f.comunicante_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3) as \'negativas\',
          (SELECT COUNT(id) FROM fatos as f WHERE tipo_fato_id <> 3 AND f.comunicante_id = militars.id AND f.status_fato_id <> 1 AND f.status_fato_id <> 3) as \'total\'
        ')
        ->join('role_user', 'users.id', '=', 'role_user.user_id') //
        ->join('militars', 'users.id', '=', 'militars.user_id') //
        ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id') //
        ->where('militars.curso_id', 'like', is_null($curso)?'%':$curso )
        // ->where('role_id', 6)
        ->orderBy('total', 'desc')->limit($limit)->distinct()->get();

        // print_r($monitores->toArray());
        // exit();
      // Configurações do Gráfico

      for ($i = 0; $i < $limit; $i++) {
        $labels[$i] = $monitores[$i]->sigla ." ".$monitores[$i]->nome;
        $qtd_positivas[$i] = $monitores[$i]->positivas;
        $qtd_negativas[$i] = $monitores[$i]->negativas;
      }

      $datasets =[
        array(
          'label' => 'Positivas' ,
          'backgroundColor' => '#388e3c',
          'data' => $qtd_positivas,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
        array(
          'label' => 'Negativas' ,
          'backgroundColor' => '#c62828',
          'data' => $qtd_negativas,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
      ];

      return response()->json([
        'labels' => $labels,
        'datasets' => $datasets
      ], 200);
    }

    public function byPelotoes(Request $request)
    {
      // print_r($request->pelotoes);
      // exit()
      $pelotoes_ids = $request->pelotoes != null?$request->pelotoes:[];


      // $pelotoes_ids = [16, 15, 14, 17];
      $limit = count($pelotoes_ids);
      $where = '1=2 ';
      if(is_array($pelotoes_ids)){
        foreach ($pelotoes_ids as $pel) {
          $where .= ' OR pelotaos.id = '.$pel;
        }
      }
      if($limit > 10) $limit = 10;
      $pelotoes = Pelotao::selectRaw('
          pelotaos.id,
          pelotaos.titulo,
          (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND f.tipo_fato_id = 1 AND f.status_fato_id <> 1 AND f.status_fato_id <> 3  GROUP by pel.id) as \'positivas\',
          (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND f.tipo_fato_id = 2 AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 GROUP by pel.id) as \'negativas\',
          (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND (f.tipo_fato_id = 1 || f.tipo_fato_id = 2) AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 GROUP by pel.id) as \'total\'
        ')
        ->whereRaw($where)
        ->orderBy('pelotaos.titulo', 'asc')
        ->limit($limit)
        ->get();

        // print_r($pelotoes->toArray());
        // exit();
      // Configurações do Gráfico

      for ($i = 0; $i < $limit; $i++) {
        $labels[$i] = $pelotoes[$i]->titulo ;
        $qtd_positivas[$i] = $pelotoes[$i]->positivas;
        $qtd_negativas[$i] = $pelotoes[$i]->negativas;
        $qtd_total[$i] = $qtd_negativas[$i] + $qtd_positivas[$i];
      }

      $datasets =[
        array(
          'label' => 'Positivas' ,
          'backgroundColor' => '#388e3c',
          'data' => $qtd_positivas,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
        array(
          'label' => 'Negativas' ,
          'backgroundColor' => '#c62828',
          'data' => $qtd_negativas,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
        array(
          'label' => 'Total de positivas e negativas' ,
          'backgroundColor' => '#555',
          'data' => $qtd_total,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
      ];

      return response()->json([
        'labels' => $labels,
        'datasets' => $datasets
      ], 200);
    }

    public function byPelotoes30Dias(Request $request)
    {
      $pelotoes_ids = $request->pelotoes != null?$request->pelotoes:[];
      // $pelotoes_ids = [16, 15, 14, 17]; //teste
      if(empty($pelotoes_ids))return null;
      $limit = count($pelotoes_ids);
      $where = '1=2 ';
      if(is_array($pelotoes_ids)){
        foreach ($pelotoes_ids as $pel) {
          $where .= ' OR pelotaos.id = '.$pel;
        }
      }
      if($limit > 10) $limit = 10;
      $pelotoes = Pelotao::selectRaw('
          pelotaos.id,
          pelotaos.titulo,
          (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND f.tipo_fato_id = 1 AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) AND CURRENT_DATE() GROUP by pel.id) as \'positivas\',
          (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND f.tipo_fato_id = 2 AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) AND CURRENT_DATE() GROUP by pel.id) as \'negativas\',
          (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND (f.tipo_fato_id = 1 || f.tipo_fato_id = 2) AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) AND CURRENT_DATE() GROUP by pel.id) as \'total\'
        ')
        ->whereRaw($where)
        ->orderBy('total', 'desc')
        ->limit($limit)
        ->get();

        // print_r($pelotoes->toArray());
        // exit();
      // Configurações do Gráfico

      for ($i = 0; $i < $limit; $i++) {
        $labels[$i] = $pelotoes[$i]->titulo ;
        $qtd_positivas[$i] = $pelotoes[$i]->positivas;
        $qtd_negativas[$i] = $pelotoes[$i]->negativas;
        $qtd_total[$i] = $qtd_negativas[$i] + $qtd_positivas[$i];
      }

      $datasets =[
        array(
          'label' => 'Positivas' ,
          'backgroundColor' => '#388e3c',
          'data' => $qtd_positivas,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
        array(
          'label' => 'Negativas' ,
          'backgroundColor' => '#c62828',
          'data' => $qtd_negativas,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
        array(
          'label' => 'Total de positivas e negativas' ,
          'backgroundColor' => '#555',
          'data' => $qtd_total,
          'borderColor' => '#FFFFFF',
          'pointRadius' => false,
          'pointColor' => '#3b8bba',
          'pointStrokeColor' => 'rgba(60,141,188,1)',
          'pointHighlightFill' => '#fff',
          'pointHighlightStroke' => 'rgba(60,141,188,1)'
        ),
      ];

      return response()->json([
        'labels' => $labels,
        'datasets' => $datasets
      ], 200);
    }

    public function tiposFatosNegativos()
    {
      $fardamento = Fato::
       where('descricao', 'like', '%fardamento%')
      ->orWhere('descricao', 'like', '%vinco%')
      ->orWhere('descricao', 'like', '%sujo%')
      ->orWhere('descricao', 'like', '%amassado%')
      ->orWhere('descricao', 'like', '%cinto%')
      ->orWhere('descricao', 'like', '%relogio%')
      ->orWhere('descricao', 'like', '%tênis%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->where('tipo_fato_id', '2')->count();

      $link = Fato::where('tipo_fato_id', '2')
      ->where('descricao', 'like', '%link%')
      ->orWhere('descricao', 'like', '%formulario%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();


      $atraso = Fato::where('tipo_fato_id', '2')
      ->where('descricao', 'like', '%atraso%')
      ->orWhere('descricao', 'like', '%horario%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();


      $sabatina = Fato::where('tipo_fato_id', '2')
      ->where('descricao', 'like', '%caderno%')
      ->orWhere('descricao', 'like', '%responder%')
      ->orWhere('descricao', 'like', '%estudar%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();

      $prazo = Fato::where('tipo_fato_id', '2')
      ->where('descricao', 'like', '%prazo%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();

      $outros = Fato::
      where('descricao', 'not like', '%atraso%')
      ->where('descricao', 'not like', '%fardamento%')
      ->Where('descricao', 'not like', '%vinco%')
      ->Where('descricao', 'not like', '%sujo%')
      ->Where('descricao', 'not like', '%amassado%')
      ->Where('descricao', 'not like', '%cinto%')
      ->Where('descricao', 'not like', '%relogio%')
      ->Where('descricao', 'not like', '%tênis%')
      ->where('descricao', 'not like', '%link%')
      ->Where('descricao', 'not like', '%horario%')
      ->where('descricao', 'not like', '%responder%')
      ->where('descricao', 'not like', '%formulario%')
      ->where('descricao', 'not like', '%prazo%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->where('tipo_fato_id', '2')->count();

      $labels[] = 'Chrome';
      $labels[] = 'IE';
      $labels[] = 'FireFox';
      $labels[] = 'Safari';
      $labels[] = 'Opera';
      $labels[] = 'Navigator';

      $data['labels'] = $labels;

      // return response()->json($data, 200);

      return '{
        labels: [
          "Fardamento",
          "Link",
          "Sabatina",
          "Atraso",
          "Prazo",
          "Outros"
        ],
        datasets: [
          {
            data: ['.$fardamento.','.$link.', '.$sabatina.', '.$atraso.', '.$prazo.', '.$outros.'],
            backgroundColor : [\'#1a237e\', \'#ffd600\', \'#e65100\', \'#1b5e20\', \'#03a9f4\', \'#607d8b\'],
          }
        ]
      }';

    }

    public function tiposFatosPositivas()
    {
      $fardamento = Fato::
       where('descricao', 'like', '%fardamento%')
      ->orWhere('descricao', 'like', '%vinco%')
      ->orWhere('descricao', 'like', '%sujo%')
      ->orWhere('descricao', 'like', '%amassado%')
      ->orWhere('descricao', 'like', '%cinto%')
      ->orWhere('descricao', 'like', '%relogio%')
      ->orWhere('descricao', 'like', '%tênis%')
      ->where('tipo_fato_id', '1')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();

      $link = Fato::where('tipo_fato_id', '1')
      ->where('descricao', 'like', '%link%')
      ->orWhere('descricao', 'like', '%formulario%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();


      $atraso = Fato::where('tipo_fato_id', '1')
      ->where('descricao', 'like', '%atraso%')
      ->orWhere('descricao', 'like', '%horario%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();


      $sabatina = Fato::where('tipo_fato_id', '1')
      ->where('descricao', 'like', '%caderno%')
      ->orWhere('descricao', 'like', '%responder%')
      ->orWhere('descricao', 'like', '%estudar%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();

      $prazo = Fato::where('tipo_fato_id', '1')
      ->where('descricao', 'like', '%prazo%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->count();

      $outros = Fato::
      where('descricao', 'not like', '%atraso%')
      ->where('descricao', 'not like', '%fardamento%')
      ->Where('descricao', 'not like', '%vinco%')
      ->Where('descricao', 'not like', '%sujo%')
      ->Where('descricao', 'not like', '%amassado%')
      ->Where('descricao', 'not like', '%cinto%')
      ->Where('descricao', 'not like', '%relogio%')
      ->Where('descricao', 'not like', '%tênis%')
      ->where('descricao', 'not like', '%link%')
      ->Where('descricao', 'not like', '%horario%')
      ->where('descricao', 'not like', '%responder%')
      ->where('descricao', 'not like', '%formulario%')
      ->where('descricao', 'not like', '%prazo%')
      ->where('status_fato_id','<>', '3') // Arquivado sem registro
      ->where('status_fato_id','<>', '1') // Aguardando aprovação
      ->where('tipo_fato_id', '1')->count();

      $labels[] = 'Chrome';
      $labels[] = 'IE';
      $labels[] = 'FireFox';
      $labels[] = 'Safari';
      $labels[] = 'Opera';
      $labels[] = 'Navigator';

      $data['labels'] = $labels;

      // return response()->json($data, 200);

      return '{
        labels: [
          "Fardamento",
          "Link",
          "Sabatina",
          "Atraso",
          "Prazo",
          "Outros"
        ],
        datasets: [
          {
            data: ['.$fardamento.','.$link.', '.$sabatina.', '.$atraso.', '.$prazo.', '.$outros.'],
            backgroundColor : [\'#1a237e\', \'#ffd600\', \'#e65100\', \'#1b5e20\', \'#03a9f4\', \'#607d8b\'],
          }
        ]
      }';

    }

    public function pieNegativasCAs()
    {
      $user = Auth::user();
      $cas = \App\CA::selectRaw('id, titulo, color,
      	(SELECT count(fatos.id) from fatos
           	JOIN militars as m on m.id = fatos.comunicado_id
           	JOIN pelotaos as p on m.pelotao_id = p.id
           	WHERE
           	fatos.status_fato_id <> 1 AND fatos.status_fato_id <> 3
          	AND fatos.tipo_fato_id = 2
           	AND p.c_a_id = c_a_s.id
          ) as positivas')->get();
      foreach ($cas as $ca) {
        $labels[] = $ca->titulo;
        $backgroundColor[] = $ca->color;
        $data[] = $ca->positivas;
      }

      // return response()->json($data, 200);
      return response()->json([
        'labels' => $labels,
        'datasets' => [
            array('data' => $data, 'backgroundColor' => $backgroundColor)
          ]
      ], 200);

    }

    public function piePositivasCAs()
    {

      $cas = \App\CA::selectRaw('id, titulo, color,
      	(SELECT count(fatos.id) from fatos
           	JOIN militars as m on m.id = fatos.comunicado_id
           	JOIN pelotaos as p on m.pelotao_id = p.id
           	WHERE
           	fatos.status_fato_id <> 1 AND fatos.status_fato_id <> 3
          	AND fatos.tipo_fato_id = 1
           	AND p.c_a_id = c_a_s.id
          ) as positivas')->get();
      foreach ($cas as $ca) {
        $labels[] = $ca->titulo;
        $backgroundColor[] = $ca->color;
        $data[] = $ca->positivas;
      }

      // return response()->json($data, 200);
      return response()->json([
        'labels' => $labels,
        'datasets' => [
            array('data' => $data, 'backgroundColor' => $backgroundColor)
          ]
      ], 200);

  //     SELECT id, titulo,
	// (SELECT count(fatos.id) from fatos
  //    	JOIN militars as m on m.id = fatos.comunicado_id
  //    	JOIN pelotaos as p on m.pelotao_id = p.id
  //    	WHERE
  //    	fatos.status_fato_id <> 1 AND fatos.status_fato_id <> 3
  //   	AND fatos.tipo_fato_id = 1
  //    	AND p.c_a_id = c_a_s.id
  //   ) as positivas,
	// (SELECT count(fatos.id) from fatos
  //    	JOIN militars as m on m.id = fatos.comunicado_id
  //    	JOIN pelotaos as p on m.pelotao_id = p.id
  //    	WHERE
  //    	fatos.status_fato_id <> 1 AND fatos.status_fato_id <> 3
  //   	AND fatos.tipo_fato_id = 2
  //    	AND p.c_a_id = c_a_s.id
  //   ) as negativas
  //
  //   FROM c_a_s

    }
}
