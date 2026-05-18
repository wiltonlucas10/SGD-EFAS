<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\User;
use App\Pelotao;
use App\Fato;
use App\DadosMilitar;
use App\Militar;

class ChartsController extends Controller
{
    public function byMonitores(Request $request)
    {
        $user = Auth::user();
        $curso = is_null($user->militar) ? null : $user->militar->curso_id;

        $limit = 15;

        $monitores = User::selectRaw('
            users.nome,
            pgrads.sigla,
            (
                SELECT COUNT(id) 
                FROM fatos as f 
                WHERE 
                    tipo_fato_id = 1 
                    AND f.comunicante_id = militars.id 
                    AND f.status_fato_id <> 1 
                    AND f.status_fato_id <> 3
            ) AS \'positivas\',
            (
                SELECT COUNT(id) 
                FROM fatos as f 
                WHERE 
                    tipo_fato_id = 2 
                    AND f.comunicante_id = militars.id 
                    AND f.status_fato_id <> 1 
                    AND f.status_fato_id <> 3
                ) AS \'negativas\',
            (
                SELECT COUNT(id) 
                FROM fatos as f 
                WHERE 
                    tipo_fato_id <> 3 
                    AND f.comunicante_id = militars.id 
                    AND f.status_fato_id <> 1 
                    AND f.status_fato_id <> 3
                ) AS \'total\'
            
        ')
        ->join('role_user', 'users.id', '=', 'role_user.user_id') //
        ->join('militars', 'users.id', '=', 'militars.user_id') //
        ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id') //
        ->where('militars.curso_id', 'like', is_null($curso) ? '%' : $curso)
        // ->where('role_id', 6)
        ->orderBy('total', 'desc')->limit($limit)->distinct()->get();

        

        // print_r($monitores->toArray());
        // exit();
        // Configurações do Gráfico

        for ($i = 0; $i < $limit; $i++) {
        $labels[$i] = $monitores[$i]->sigla . " " . $monitores[$i]->nome;
        $qtd_positivas[$i] = $monitores[$i]->positivas;
        $qtd_negativas[$i] = $monitores[$i]->negativas;
        }

        $datasets = [
        array(
            'label' => 'Positivas',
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
            'label' => 'Negativas',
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
        'datasets' => $datasets,
        'monitores' => $monitores
        ], 200);
    }

    // Antigo
    //   public function byPelotoes(Request $request)
    //   {
    //     // $pelotoes_ids = $request->pelotoes != null ? $request->pelotoes : [];
    //     $pelotoes_ids = Pelotao::idsPelotoes();

    //     // $pelotoes_ids = [16, 15, 14, 17];
    //     $limit = count($pelotoes_ids);
    //     $where = '1=2 ';

    //     if (is_array($pelotoes_ids)) {
    //       foreach ($pelotoes_ids as $pel) {
    //         $where .= ' OR pelotaos.id = ' . $pel;
    //       }
    //     }
    //     if ($limit > 10)
    //       $limit = 10;

        

    //     $pelotoes = Pelotao::selectRaw('
    //       pelotaos.id,
    //       pelotaos.titulo,
    //       (
    //         SELECT 
    //           COUNT(f.id) AS qtd 
    //         FROM fatos AS f 
    //         JOIN militars AS mi ON f.comunicado_id = mi.id 
    //         JOIN pelotaos AS pel ON pel.id = mi.pelotao_id 
    //         WHERE pel.id = pelotaos.id 
    //           AND f.tipo_fato_id = 1 
    //           AND f.status_fato_id <> 1 
    //           AND f.status_fato_id <> 3  
    //         GROUP BY pel.id
    //       ) AS \'positivas\',
    //       (
    //         SELECT 
    //           COUNT(f.id) AS qtd 
    //         FROM fatos AS f 
    //         JOIN militars AS mi ON f.comunicado_id = mi.id 
    //         JOIN pelotaos AS pel ON pel.id = mi.pelotao_id 
    //         WHERE pel.id = pelotaos.id 
    //           AND f.tipo_fato_id = 2 
    //           AND f.status_fato_id <> 1 
    //           AND f.status_fato_id <> 3
    //         GROUP BY pel.id
    //       ) AS \'negativas\',
    //       (
    //         SELECT 
    //           COUNT(f.id) AS qtd 
    //         FROM fatos AS f 
    //         JOIN militars AS mi ON f.comunicado_id = mi.id 
    //         JOIN pelotaos AS pel ON pel.id = mi.pelotao_id 
    //         WHERE pel.id = pelotaos.id 
    //           AND (f.tipo_fato_id = 1 || f.tipo_fato_id = 2) 
    //           AND f.status_fato_id <> 1 
    //           AND f.status_fato_id <> 3 
    //         GROUP BY pel.id
    //       ) as \'total\'
    //     ')
    //     ->whereRaw($where)
    //     ->orderBy('pelotaos.titulo', 'asc')
    //     ->limit($limit)
    //     ->get();

    //     // print_r($pelotoes->toArray());
    //     // exit();
    //     // Configurações do Gráfico

    //     for ($i = 0; $i < $limit; $i++) {
    //       $labels[$i] = $pelotoes[$i]->titulo;
    //       $qtd_positivas[$i] = $pelotoes[$i]->positivas;
    //       $qtd_negativas[$i] = $pelotoes[$i]->negativas;
    //       $qtd_total[$i] = $qtd_negativas[$i] + $qtd_positivas[$i];
    //     }

    //     $datasets = [
    //       array(
    //         'label' => 'Positivas',
    //         'backgroundColor' => '#388e3c',
    //         'data' => $qtd_positivas,
    //         'borderColor' => '#FFFFFF',
    //         'pointRadius' => false,
    //         'pointColor' => '#3b8bba',
    //         'pointStrokeColor' => 'rgba(60,141,188,1)',
    //         'pointHighlightFill' => '#fff',
    //         'pointHighlightStroke' => 'rgba(60,141,188,1)'
    //       ),
    //       array(
    //         'label' => 'Negativas',
    //         'backgroundColor' => '#c62828',
    //         'data' => $qtd_negativas,
    //         'borderColor' => '#FFFFFF',
    //         'pointRadius' => false,
    //         'pointColor' => '#3b8bba',
    //         'pointStrokeColor' => 'rgba(60,141,188,1)',
    //         'pointHighlightFill' => '#fff',
    //         'pointHighlightStroke' => 'rgba(60,141,188,1)'
    //       ),
    //       // array(
    //       //   'label' => 'Total de positivas e negativas',
    //       //   'backgroundColor' => '#555',
    //       //   'data' => $qtd_total,
    //       //   'borderColor' => '#FFFFFF',
    //       //   'pointRadius' => false,
    //       //   'pointColor' => '#3b8bba',
    //       //   'pointStrokeColor' => 'rgba(60,141,188,1)',
    //       //   'pointHighlightFill' => '#fff',
    //       //   'pointHighlightStroke' => 'rgba(60,141,188,1)'
    //       // ),
    //     ];

    //     return response()->json([
    //       'labels' => $labels,
    //       'datasets' => $datasets
    //     ], 200);
    //   }

    // Funcional
    // public function byPelotoes(Request $request)
    // {
    //     // Pegando os IDs dos pelotões via model
    //     $pelotoes_ids = Pelotao::idsPelotoes();

    //     // Log dos IDs dos pelotões
    //     // Log::info('IDs dos pelotões:', $pelotoes_ids);

    //     if (empty($pelotoes_ids)) { 
    //         return response()->json(['labels' => [], 'datasets' => []], 200);
    //     }

    //     $limit = min(10, count($pelotoes_ids));

    //     // Busca os pelotões com contagem de fatos usando Eloquent + withCount
    //     $pelotoes = Pelotao::withCount([
    //         'militares as positivas' => function($query) {
    //             $query->join('fatos as f', 'f.comunicado_id', '=', 'militars.id')
    //                 ->where('f.tipo_fato_id', 1)
    //                 ->whereNotIn('f.status_fato_id', [1,3]);
    //         },
    //         'militares as negativas' => function($query) {
    //             $query->join('fatos as f', 'f.comunicado_id', '=', 'militars.id')
    //                 ->where('f.tipo_fato_id', 2)
    //                 ->whereNotIn('f.status_fato_id', [1,3]);
    //         },
    //         'militares as total' => function($query) {
    //             $query->join('fatos as f', 'f.comunicado_id', '=', 'militars.id')
    //                 ->whereIn('f.tipo_fato_id', [1,2])
    //                 ->whereNotIn('f.status_fato_id', [1,3]);
    //         }
    //     ])
    //     ->whereIn('id', $pelotoes_ids)
    //     ->orderBy('titulo', 'asc')
    //     ->limit($limit)
    //     ->get();

    //     Log::info('Pelotões:', $pelotoes->toArray());


    //     // Preparando arrays para o gráfico
    //     $labels = [];
    //     $qtd_positivas = [];
    //     $qtd_negativas = [];
    //     $qtd_total = [];

    //     foreach ($pelotoes as $pel) {
    //         $labels[] = $pel->titulo;
    //         $qtd_positivas[] = $pel->positivas ?? 0;
    //         $qtd_negativas[] = $pel->negativas ?? 0;
    //         $qtd_total[] = $pel->total ?? 0;
    //     }

    //     $datasets = [
    //         [
    //             'label' => 'Positivas',
    //             'backgroundColor' => '#388e3c',
    //             'data' => $qtd_positivas
    //         ],
    //         [
    //             'label' => 'Negativas',
    //             'backgroundColor' => '#c62828',
    //             'data' => $qtd_negativas
    //         ],
    //         // [
    //         //     'label' => 'Total de positivas e negativas',
    //         //     'backgroundColor' => '#555',
    //         //     'data' => $qtd_total
    //         // ]
    //     ];

    //     return response()->json([
    //         'labels' => $labels,
    //         'datasets' => $datasets
    //     ], 200);
    // }

    public function byPelotoes()
    {
        // Pegando os IDs dos pelotões via model
        $pelotoes_ids = Pelotao::idsPelotoes();

        // Log dos IDs dos pelotões
        // Log::info('IDs dos pelotões:', $pelotoes_ids);

        if (empty($pelotoes_ids)) { 
            return response()->json(['labels' => [], 'datasets' => []], 200);
        }

        $limit = min(10, count($pelotoes_ids));

        // Busca os pelotões com contagem de fatos usando Eloquent + withCount
        $pelotoes = Pelotao::withCount([
            'militares as positivas' => function($query) {
                $query->join(
                    'fatos as f', 
                    'f.comunicado_id', 
                    '=', 
                    'militars.id'
                )
                ->where('f.tipo_fato_id', 1)
                ->whereNotIn('f.status_fato_id', [1,3]);
            },
            'militares as negativas' => function($query) {
                $query->join(
                    'fatos as f', 
                    'f.comunicado_id', 
                    '=', 
                    'militars.id'
                )
                ->where('f.tipo_fato_id', 2)
                ->whereNotIn('f.status_fato_id', [1,3]);
            },
            'militares as total' => function($query) {
                $query->join(
                    'fatos as f', 
                    'f.comunicado_id', 
                    '=', 
                    'militars.id'
                )
                ->whereIn('f.tipo_fato_id', [1,2])
                ->whereNotIn('f.status_fato_id', [1,3]);
            }
        ])
        ->whereIn('id', $pelotoes_ids)
        ->orderBy('titulo', 'asc')
        ->limit($limit)
        ->get();

        Log::info('Pelotões:', $pelotoes->toArray());


        // Preparando arrays para o gráfico
        $labels = [];
        $qtd_positivas = [];
        $qtd_negativas = [];
        $qtd_total = [];

        foreach ($pelotoes as $pel) {
            $labels[] = $pel->titulo;
            $qtd_positivas[] = $pel->positivas ?? 0;
            $qtd_negativas[] = $pel->negativas ?? 0;
            $qtd_total[] = $pel->total ?? 0;
        }

        $datasets = [
            [
                'label' => 'Positivas',
                'backgroundColor' => '#388e3c',
                'data' => $qtd_positivas
            ],
            [
                'label' => 'Negativas',
                'backgroundColor' => '#c62828',
                'data' => $qtd_negativas
            ],
            // Caso queira exibir o total no gráfico é só 
            // descomentar o código abaixo...
            // [
            //     'label' => 'Total de positivas e negativas',
            //     'backgroundColor' => '#555',
            //     'data' => $qtd_total
            // ]
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets
        ], 200);
    }



    // Deixar essa função no QAP para ser usada...
    public function byPelotoes30Dias(Request $request)
    {
        $pelotoes_ids = $request->pelotoes != null ? $request->pelotoes : [];
        
        // $pelotoes_ids = [255,256,257];
        // $pelotoes_ids = Pelotao::idsPelotoes();
        // Log::info('Retorno de idsPelotoes:', $pelotoes_ids->toArray());

        
        if (empty($pelotoes_ids))
        return null;
        
        $limit = count($pelotoes_ids);
        $where = '1=2 ';
        
        if (is_array($pelotoes_ids)) {
        foreach ($pelotoes_ids as $pel) {
            $where .= ' OR pelotaos.id = ' . $pel;
        }
        }
        
        if ($limit > 10)
        $limit = 10;
        
        // $pelotoes = Pelotao::selectRaw('
        //       pelotaos.id,
        //       pelotaos.titulo,
        //       (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND f.tipo_fato_id = 1 AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) AND CURRENT_DATE() GROUP by pel.id) as \'positivas\',
        //       (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND f.tipo_fato_id = 2 AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) AND CURRENT_DATE() GROUP by pel.id) as \'negativas\',
        //       (SELECT count(f.id) as qtd FROM fatos as f JOIN militars as mi on f.comunicado_id = mi.id JOIN pelotaos as pel on pel.id = mi.pelotao_id Where pel.id = pelotaos.id AND (f.tipo_fato_id = 1 || f.tipo_fato_id = 2) AND f.status_fato_id <> 1 AND f.status_fato_id <> 3 AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) AND CURRENT_DATE() GROUP by pel.id) as \'total\'
        //     ')
        //   ->whereRaw($where)
        //   ->orderBy('total', 'desc')
        //   ->limit($limit)
        //   ->get();

        $pelotoes = Pelotao::selectRaw('
            pelotaos.id,
            pelotaos.titulo,
            (
                SELECT 
                    COUNT(f.id) AS qtd
                FROM fatos AS f
                JOIN militars AS mi 
                    ON f.comunicado_id = mi.id
                JOIN pelotaos AS pel 
                    ON pel.id = mi.pelotao_id
                WHERE pel.id = pelotaos.id
                    AND f.tipo_fato_id = 1
                    AND f.status_fato_id <> 1
                    AND f.status_fato_id <> 3
                    AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) 
                    AND CURRENT_DATE()
                GROUP BY pel.id
            ) AS \'positivas\',
            (
                SELECT count(f.id) as qtd
                FROM fatos as f 
                JOIN militars as mi 
                    ON f.comunicado_id = mi.id 
                JOIN pelotaos as pel 
                    ON pel.id = mi.pelotao_id 
                WHERE pel.id = pelotaos.id 
                    AND f.tipo_fato_id = 2 
                    AND f.status_fato_id <> 1 
                    AND f.status_fato_id <> 3 
                    AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) 
                    AND CURRENT_DATE() 
                GROUP by pel.id
            ) as \'negativas\',
            (
                SELECT count(f.id) AS qtd 
                FROM fatos as f 
                JOIN militars as mi 
                    ON f.comunicado_id = mi.id 
                JOIN pelotaos as pel 
                    ON pel.id = mi.pelotao_id 
                WHERE pel.id = pelotaos.id 
                    AND (f.tipo_fato_id = 1 || f.tipo_fato_id = 2) 
                    AND f.status_fato_id <> 1 
                    AND f.status_fato_id <> 3 
                    AND f.data_hora BETWEEN DATE_ADD(CURRENT_DATE(), INTERVAL -30 DAY) 
                    AND CURRENT_DATE() GROUP by pel.id
            ) AS \'total\'
        ')
        ->whereRaw($where)
        ->orderBy('total', 'desc')
        ->limit($limit)
        ->get();

        // print_r($pelotoes->toArray());
        // exit();
        // Configurações do Gráfico

        for ($i = 0; $i < $limit; $i++) {
        $labels[$i] = $pelotoes[$i]->titulo;
        $qtd_positivas[$i] = $pelotoes[$i]->positivas;
        $qtd_negativas[$i] = $pelotoes[$i]->negativas;
        $qtd_total[$i] = $qtd_negativas[$i] + $qtd_positivas[$i];
        }

        $datasets = [
        array(
            'label' => 'Positivas',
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
            'label' => 'Negativas',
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
            'label' => 'Total de positivas e negativas',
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
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->where('tipo_fato_id', '2')->count();

        $link = Fato::where('tipo_fato_id', '2')
        ->where('descricao', 'like', '%link%')
        ->orWhere('descricao', 'like', '%formulario%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();


        $atraso = Fato::where('tipo_fato_id', '2')
        ->where('descricao', 'like', '%atraso%')
        ->orWhere('descricao', 'like', '%horario%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();


        $sabatina = Fato::where('tipo_fato_id', '2')
        ->where('descricao', 'like', '%caderno%')
        ->orWhere('descricao', 'like', '%responder%')
        ->orWhere('descricao', 'like', '%estudar%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();

        $prazo = Fato::where('tipo_fato_id', '2')
        ->where('descricao', 'like', '%prazo%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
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
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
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
                data: [' . $fardamento . ',' . $link . ', ' . $sabatina . ', ' . $atraso . ', ' . $prazo . ', ' . $outros . '],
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
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();

        $link = Fato::where('tipo_fato_id', '1')
        ->where('descricao', 'like', '%link%')
        ->orWhere('descricao', 'like', '%formulario%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();


        $atraso = Fato::where('tipo_fato_id', '1')
        ->where('descricao', 'like', '%atraso%')
        ->orWhere('descricao', 'like', '%horario%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();


        $sabatina = Fato::where('tipo_fato_id', '1')
        ->where('descricao', 'like', '%caderno%')
        ->orWhere('descricao', 'like', '%responder%')
        ->orWhere('descricao', 'like', '%estudar%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
        ->count();

        $prazo = Fato::where('tipo_fato_id', '1')
        ->where('descricao', 'like', '%prazo%')
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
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
        ->where('status_fato_id', '<>', '3') // Arquivado sem registro
        ->where('status_fato_id', '<>', '1') // Aguardando aprovação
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
                data: [' . $fardamento . ',' . $link . ', ' . $sabatina . ', ' . $atraso . ', ' . $prazo . ', ' . $outros . '],
                backgroundColor : [\'#1a237e\', \'#ffd600\', \'#e65100\', \'#1b5e20\', \'#03a9f4\', \'#607d8b\'],
            }
            ]
        }';

    }

    // Antigo
    //   public function pieNegativasCAs()
    //   {
    //     $curso = Auth::user()->militar->curso_id;
    //     $cas = \App\CA::selectRaw('id, titulo, color,
    //       (
    //         SELECT 
    //           COUNT(fatos.id) FROM fatos
    //         JOIN militars AS m ON m.id = fatos.comunicado_id
    //         JOIN pelotaos AS p ON m.pelotao_id = p.id
    //         WHERE fatos.status_fato_id <> 1 
    //           AND fatos.status_fato_id <> 3
    //           AND fatos.tipo_fato_id = 2
    //           AND p.c_a_id = c_a_s.id
    //           AND p.curso_id = ' . $curso . '
    //       ) as negativas')
    //       ->whereExists(function ($query) use ($curso) {
    //         $query->select(\DB::raw(1))
    //           ->from('pelotaos')
    //           ->whereRaw('pelotaos.c_a_id = c_a_s.id')
    //           ->where('pelotaos.curso_id', $curso);
    //       })
    //       ->get();
        
    //       foreach ($cas as $ca) {
    //         $labels[] = $ca->titulo;
    //         $backgroundColor[] = $ca->color;
    //         $data[] = $ca->negativas;
    //       }

    //     return response()->json([
    //       'labels' => $labels,
    //       'datasets' => [
    //         array('data' => $data, 'backgroundColor' => $backgroundColor)
    //       ]
    //     ], 200);
    //   }


    public function pieNegativasCAs()
    {
        $curso = Auth::user()->militar->curso_id;

        $labels = [];
        $backgroundColor = [];
        $data = [];

        // Pega todos os pelotões do curso (exceto curso_id 28)
        $pelotoes = DB::table('pelotaos')
            ->where('curso_id', $curso)
            ->where('curso_id', '<>', 28)
            ->get();

        // Agrupa os pelotões por CA
        $pelotoesPorCA = $pelotoes->groupBy('c_a_id');

        foreach ($pelotoesPorCA as $ca_id => $pels) {
            $ca = \App\CA::find($ca_id);

            if (!$ca) {
                Log::warning(
                    'CA não encontrada', 
                    [
                        'c_a_id' => $ca_id, 
                        'Pelotoes_ids' => $pels->pluck('id')->toArray()
                    ]
                );
                continue;
            }

            // Soma as negativas de todos os pelotões deste CA
            $pelotoes_ids = $pels->pluck('id');
            $negativas = DB::table('fatos')
                ->whereIn(
                    'comunicado_id', 
                    function($query) use ($pelotoes_ids) {
                        $query->select('id')
                            ->from('militars')
                            ->whereIn('pelotao_id', $pelotoes_ids);
                    }
                )
                ->where('tipo_fato_id', 2)
                ->whereNotIn('status_fato_id', [1,3])
                ->count();

            $labels[] = $ca->titulo;
            $backgroundColor[] = $ca->color;
            $data[] = $negativas;
        }

        $totalNegativas = array_sum($data);

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                ]
            ],
            'totalNegativas' => $totalNegativas
        ], 200);
    }

    // Antigo
    //   public function piePositivasCAs()
    //   {
    //     $curso = Auth::user()->militar->curso_id;
    //     $cas = \App\CA::selectRaw('id, titulo, color,
    //       	(SELECT count(fatos.id) from fatos
    //            	JOIN militars as m on m.id = fatos.comunicado_id
    //            	JOIN pelotaos as p on m.pelotao_id = p.id
    //            	WHERE
    //            	fatos.status_fato_id <> 1 AND fatos.status_fato_id <> 3
    //           	AND fatos.tipo_fato_id = 1
    //            	AND p.c_a_id = c_a_s.id
    //             AND p.curso_id = ' . $curso . '
    //           ) as positivas')
    //       ->whereExists(function ($query) use ($curso) {
    //         $query->select(\DB::raw(1))
    //           ->from('pelotaos')
    //           ->whereRaw('pelotaos.c_a_id = c_a_s.id')
    //           ->where('pelotaos.curso_id', $curso);
    //       })
    //       ->get();

    //     foreach ($cas as $ca) {
    //       $labels[] = $ca->titulo;
    //       $backgroundColor[] = $ca->color;
    //       $data[] = $ca->positivas;
    //     }

    //     // return response()->json($data, 200);
    //     return response()->json([
    //       'labels' => $labels,
    //       'datasets' => [
    //         array('data' => $data, 'backgroundColor' => $backgroundColor)
    //       ]
    //     ], 200);
    //   }


    public function piePositivasCAs()
    {
        $curso = Auth::user()->militar->curso_id;

        $labels = [];
        $backgroundColor = [];
        $data = [];

        // Pega todos os pelotões do curso (exceto curso_id 28)
        $pelotoes = DB::table('pelotaos')
            ->where('curso_id', $curso)
            ->where('curso_id', '<>', 28)
            ->get();

        // Agrupa os pelotões por CA
        $pelotoesPorCA = $pelotoes->groupBy('c_a_id');

        foreach ($pelotoesPorCA as $ca_id => $pels) {
            $ca = \App\CA::find($ca_id);

            if (!$ca) {
                Log::warning(
                    'CA não encontrada', 
                    [
                        'c_a_id' => $ca_id, 
                        'Pelotoes_ids' => $pels->pluck('id')->toArray()
                    ]
                );
                continue;
            }

            // Soma as positivas de todos os pelotões deste CA
            $pelotoes_ids = $pels->pluck('id');
            $positivas = DB::table('fatos')
                ->whereIn(
                    'comunicado_id', 
                    function($query) use ($pelotoes_ids) {
                        $query->select('id')
                            ->from('militars')
                            ->whereIn('pelotao_id', $pelotoes_ids);
                    }
                )
                ->where('tipo_fato_id', 1)
                ->whereNotIn('status_fato_id', [1,3])
                ->count();

            $labels[] = $ca->titulo;
            $backgroundColor[] = $ca->color;
            $data[] = $positivas;
        }

        $totalPositivas = array_sum($data);

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                ]
            ],
            'totalPositivas' => $totalPositivas
        ], 200);
    }

    // public function lineFatosPorMes($ano = null)
    // {
    //     $ano = $ano ?? date('Y'); // usa o ano atual se não informado

    //     // Labels do gráfico (Janeiro a Dezembro)
    //     $labels = [
    //         'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
    //         'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
    //     ];

    //     // Inicializando arrays de dados
    //     $positivos = array_fill(0, 12, 0);
    //     $negativos = array_fill(0, 12, 0);

    //     // Consulta agrupando por mês e tipo de fato
    //     $fatos = DB::table('fatos')
    //         ->select(
    //             DB::raw('MONTH(data_hora) as mes'),
    //             'tipo_fato_id',
    //             DB::raw('COUNT(*) as total')
    //         )
    //         ->whereYear('data_hora', $ano)
    //         ->whereNotIn('status_fato_id', [1, 3]) // exemplo de filtro
    //         ->groupBy('mes', 'tipo_fato_id')
    //         ->get();

    //     // Preenchendo arrays com os dados do banco
    //     foreach ($fatos as $fato) {
    //         $indice = $fato->mes - 1; // array começa do 0
    //         if ($fato->tipo_fato_id == 1) {
    //             $positivos[$indice] = $fato->total;
    //         } elseif ($fato->tipo_fato_id == 2) {
    //             $negativos[$indice] = $fato->total;
    //         }
    //     }

    //     // Preparando datasets para Chart.js
    //     $datasets = [
    //         [
    //             'label' => 'Fatos Positivos',
    //             'borderColor' => '#388e3c',
    //             'backgroundColor' => 'rgba(56, 142, 60, 0.2)',
    //             'fill' => false,
    //             'data' => $positivos
    //         ],
    //         [
    //             'label' => 'Fatos Negativos',
    //             'borderColor' => '#c62828',
    //             'backgroundColor' => 'rgba(198, 40, 40, 0.2)',
    //             'fill' => false,
    //             'data' => $negativos
    //         ]
    //     ];

    //     return response()->json([
    //         'labels' => $labels,
    //         'datasets' => $datasets
    //     ], 200);
    // }

    //funcionall
    // public function lineFatosPorMes(Request $request)
    // {
    //     $curso = Auth::user()->militar->curso_id;

    //     // Labels do gráfico (Janeiro a Dezembro)
    //     $labels = [
    //         'Janeiro', 
    //         'Fevereiro', 
    //         'Março', 
    //         'Abril', 
    //         'Maio', 
    //         'Junho',
    //         'Julho', 
    //         'Agosto', 
    //         'Setembro', 
    //         'Outubro', 
    //         'Novembro', 
    //         'Dezembro'
    //     ];

    //     // Inicializando arrays de dados
    //     $positivos = array_fill(0, 12, 0);
    //     $negativos = array_fill(0, 12, 0);
    //     $neutros = array_fill(0, 12, 0);


        
    //     // // 🔍 Filtro: por pelotão ou por militar
    //     // if ($request->has('militar_id')) {
    //     //     // Filtro por militar específico
    //     //     $militares_ids = [$request->militar_id];
    //     // } elseif ($request->has('pelotao_id')) {
    //     //     // Filtro por pelotão específico
    //     //     $militares_ids = DB::table('militars')
    //     //         ->where('pelotao_id', $request->pelotao_id)
    //     //         ->pluck('id');
    //     // } else {
    //     //     // Filtro geral por curso (excluindo curso_id 28)
    //     //     $pelotoes_ids = DB::table('pelotaos')
    //     //         ->where('curso_id', $curso)
    //     //         ->where('curso_id', '<>', 28)
    //     //         ->pluck('id');

    //     //     $militares_ids = DB::table('militars')
    //     //         ->whereIn('pelotao_id', $pelotoes_ids)
    //     //         ->pluck('id');
    //     // }

    //     // Pega todos os pelotões do curso do usuário (exceto curso_id 28)
    //     $pelotoes_ids = DB::table('pelotaos')
    //         ->where('curso_id', $curso)
    //         ->where('curso_id', '<>', 28)
    //         ->pluck('id');

    //     // Pega todos os militares desses pelotões
    //     $militares_ids = DB::table('militars')
    //         ->whereIn('pelotao_id', $pelotoes_ids)
    //         ->pluck('id');

    //     // Pega todos os fatos válidos desses militares, sem filtro de ano
    //     $fatos = DB::table('fatos')
    //         ->whereIn('comunicado_id', $militares_ids)
    //         ->whereNotIn('status_fato_id', [1, 3])
    //         ->get();

    //     // Agrupa manualmente por mês e tipo
    //     foreach ($fatos as $fato) {
    //         $mes = (int)date('n', strtotime($fato->data_hora)) - 1;
            
    //         if ($fato->tipo_fato_id == 1) {
    //             $positivos[$mes]++;
    //         } elseif ($fato->tipo_fato_id == 2) {
    //             $negativos[$mes]++;
    //         } elseif ($fato->tipo_fato_id == 3) {
    //             $neutros[$mes]++;
    //         }
    //     }

    //     // Preparando datasets para Chart.js
    //     $datasets = [
    //         [
    //             'label' => 'Fatos Positivos',
    //             'borderColor' => '#388e3c',
    //             'backgroundColor' => 'rgba(56, 142, 60, 0.2)',
    //             'fill' => false,
    //             'data' => $positivos
    //         ],
    //         [
    //             'label' => 'Fatos Negativos',
    //             'borderColor' => '#c62828',
    //             'backgroundColor' => 'rgba(198, 40, 40, 0.2)',
    //             'fill' => false,
    //             'data' => $negativos
    //         ],
    //         [
    //             'label' => 'Fatos Neutros',
    //             'borderColor' => '#808080',
    //             'backgroundColor' => 'rgba(160, 160, 160, 0.2)',
    //             'fill' => false,
    //             'data' => $neutros
    //         ],
    //     ];

    //     return response()->json([
    //         'labels' => $labels,
    //         'datasets' => $datasets
    //     ], 200);
    // }

    public function lineFatosPorMes(Request $request)
{
    $curso = Auth::user()->militar->curso_id;

    // Labels do gráfico (Janeiro a Dezembro)
    $labels = [
        'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
    ];

    $positivos = array_fill(0, 12, 0);
    $negativos = array_fill(0, 12, 0);
    $neutros = array_fill(0, 12, 0);

    // --- Filtro opcional por pelotão ---
    $queryPelotoes = DB::table('pelotaos')
        ->where('curso_id', $curso)
        ->where('curso_id', '<>', 28);

    if ($request->filled('select_pelotao')) {
        $queryPelotoes->where('id', $request->select_pelotao);
    }

    $pelotoes_ids = $queryPelotoes->pluck('id');

    // --- Busca militares filtrados ---
    $queryMilitares = DB::table('militars')
        ->whereIn('pelotao_id', $pelotoes_ids);

    if ($request->filled('nome')) {
        $queryMilitares->where('nome_completo', 'like', '%' . $request->nome . '%');
    }

    $militares_ids = $queryMilitares->pluck('id');

    // --- Busca fatos válidos ---
    $fatos = DB::table('fatos')
        ->whereIn('comunicado_id', $militares_ids)
        ->whereNotIn('status_fato_id', [1, 3])
        ->get();

    // --- Agrupa por mês e tipo ---
    foreach ($fatos as $fato) {
        $mes = (int)date('n', strtotime($fato->data_hora)) - 1;

        if ($fato->tipo_fato_id == 1) {
            $positivos[$mes]++;
        } elseif ($fato->tipo_fato_id == 2) {
            $negativos[$mes]++;
        } elseif ($fato->tipo_fato_id == 3) {
            $neutros[$mes]++;
        }
    }

    $datasets = [
        [
            'label' => 'Fatos Positivos',
            'borderColor' => '#388e3c',
            'backgroundColor' => 'rgba(56, 142, 60, 0.2)',
            'fill' => false,
            'data' => $positivos
        ],
        [
            'label' => 'Fatos Negativos',
            'borderColor' => '#c62828',
            'backgroundColor' => 'rgba(198, 40, 40, 0.2)',
            'fill' => false,
            'data' => $negativos
        ],
        [
            'label' => 'Fatos Neutros',
            'borderColor' => '#808080',
            'backgroundColor' => 'rgba(160, 160, 160, 0.2)',
            'fill' => false,
            'data' => $neutros
        ],
    ];

    return response()->json([
        'labels' => $labels,
        'datasets' => $datasets
    ], 200);
}


    public function doughnutsCNH()
    {

        $categoriasCNH = DadosMilitar::join('militars', 'dados_militars.militar_id', '=', 'militars.id')
            ->where('militars.pgrad_id', 22)
            ->where('militars.curso_id', '<>', 28)
            ->selectRaw("
                CASE 
                    WHEN dados_militars.categoria_cnh IS NULL OR dados_militars.categoria_cnh = '' THEN 'NÃO POSSUI/PREECHEU CNH'
                    ELSE CONCAT('CNH ', dados_militars.categoria_cnh)
                END as categoria_cnh
            ")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('categoria_cnh')
            ->pluck('total', 'categoria_cnh');




        
        // Labels (chaves do pluck)
        $labels = $categoriasCNH->keys();

        // Dados (valores do pluck)
        $data = $categoriasCNH->values();

        // Paleta de cores (defina quantas quiser, Chart.js repete se faltar)
        $backgroundColor = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
            '#9966FF', '#FF9F40', '#66FF66', '#FF6666',
            '#66B2FF', '#CCCCCC'
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                ]
            ]
        ], 200);

    }

    public function doughnutsCredenciamento()
    {
    
        $curso = Auth::user()->militar->curso_id;

        $categoriasCredenciamento = DadosMilitar::join('militars', 'dados_militars.militar_id', '=', 'militars.id')
            ->where('militars.pgrad_id', 22)
            ->where('curso_id', $curso)
            ->where('curso_id', '<>', 28)
            ->selectRaw("
                CASE 
                    WHEN dados_militars.categoria_credenciamento IS NULL OR dados_militars.categoria_credenciamento = '' 
                    THEN 'NÃO POSSUI/PREECHEU CREDENCIAMENTO'
                    ELSE CONCAT('CNH ', dados_militars.categoria_credenciamento)
                END as categoria_credenciamento_label
            ")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('categoria_credenciamento_label')
            ->pluck('total', 'categoria_credenciamento_label');





        
        // Labels (chaves do pluck)
        $labels = $categoriasCredenciamento->keys();

        // Dados (valores do pluck)
        $data = $categoriasCredenciamento->values();

        // Paleta de cores (defina quantas quiser, Chart.js repete se faltar)
        $backgroundColor = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
            '#9966FF', '#FF9F40', '#66FF66', '#FF6666',
            '#66B2FF', '#CCCCCC'
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                ]
            ]
        ], 200);

    }

    public function pieVeiculoParticular()
    {
    
        $curso = Auth::user()->militar->curso_id;

        $veiculoParticular = DadosMilitar::join(
            'militars', 
            'dados_militars.militar_id', 
            '=', 
            'militars.id'
        )
            ->where('militars.pgrad_id', 22)
            ->where('militars.curso_id', $curso)
            ->where('militars.curso_id', '<>', 28)
            ->selectRaw("
                CASE
                    WHEN dados_militars.placa_veiculo1 IS NULL 
                        OR dados_militars.placa_veiculo1 = ''
                    THEN 'NÃO POSSUI VEÍCULO'
                    ELSE 'POSSUI VEÍCULO'
                END as veiculo_label
            ")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('veiculo_label')
            ->pluck('total', 'veiculo_label');

        // Labels (chaves do pluck)
        $labels = $veiculoParticular->keys();

        // Dados (valores do pluck)
        $data = $veiculoParticular->values();

        // Paleta de cores (defina quantas quiser, Chart.js repete se faltar)
        $backgroundColor = [
            '#FF6384', '#36A2EB', 
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                ]
            ]
        ], 200);

    }

    public function pieArmaParticular()
    {
    
        $curso = Auth::user()->militar->curso_id;

        $armaParticular = DadosMilitar::join(
            'militars', 
            'dados_militars.militar_id', 
            '=', 
            'militars.id'
        )
            ->where('militars.pgrad_id', 22)
            ->where('militars.curso_id', $curso)
            ->where('militars.curso_id', '<>', 28)
            ->selectRaw("
                CASE
                    WHEN dados_militars.craf_armamento1 IS NULL 
                        OR dados_militars.craf_armamento1 = ''
                    THEN 'NÃO POSSUI ARMA PARTICULAR'
                    ELSE 'POSSUI ARMA PARTICULAR'
                END as armamento_label
            ")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('armamento_label')
            ->pluck('total', 'armamento_label');

        // Labels (chaves do pluck)
        $labels = $armaParticular->keys();

        // Dados (valores do pluck)
        $data = $armaParticular->values();

        // Paleta de cores (defina quantas quiser, Chart.js repete se faltar)
        $backgroundColor = [
            '#FF6384', '#36A2EB' 
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                ]
            ]
        ], 200);

    }

    public function barEstadoCivil()
    {
        $curso = Auth::user()->militar->curso_id;

        $estadoCivil = DadosMilitar::rightJoin(
            'militars', 
            'dados_militars.militar_id', 
            '=', 
            'militars.id'
        )
            ->leftJoin(
                'estado_civils', 
                'dados_militars.estado_civil_id', 
                '=', 
                'estado_civils.id'
            )
                ->where('militars.pgrad_id', 22)
                ->where('militars.curso_id', $curso)
                ->where('militars.curso_id', '<>', 28)
                ->selectRaw("
                    COALESCE(
                        estado_civils.titulo, 
                        'Não Preencheu'
                    ) AS estado_civil_label,
                    COUNT(*) as total
                ")
                ->groupByRaw("COALESCE(estado_civils.titulo, 'Não Preencheu')")
                ->pluck('total', 'estado_civil_label');


        // Labels (chaves do pluck → títulos do estado civil)
        $labels = $estadoCivil->keys();

        // Dados (valores do pluck → quantidade por estado civil)
        $data = $estadoCivil->values();

        // Paleta de cores (pode expandir ou deixar o Chart.js repetir)
        $backgroundColor = [
            '#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF'
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor,
                    'label' => null
                ]
            ]
        ], 200);
    }

    public function barEscolaridade()
    {
        $curso = Auth::user()->militar->curso_id;

        $escolaridade = DadosMilitar::rightJoin(
            'militars', 
            'dados_militars.militar_id', 
            '=', 
            'militars.id'
        )
            ->leftJoin(
                'escolaridades', 
                'dados_militars.escolaridade_id', 
                '=', 
                'escolaridades.id'
            )
                ->where('militars.pgrad_id', 22)
                ->where('militars.curso_id', $curso)
                ->where('militars.curso_id', '<>', 28)
                ->selectRaw("
                    COALESCE(
                        escolaridades.titulo, 
                        'Não Preencheu'
                    ) AS estado_civil_label,
                    COUNT(*) as total
                ")
                ->groupByRaw("COALESCE(escolaridades.titulo, 'Não Preencheu')")
                ->pluck('total', 'estado_civil_label');


        // Labels (chaves do pluck → títulos do estado civil)
        $labels = $escolaridade->keys();

        // Dados (valores do pluck → quantidade por estado civil)
        $data = $escolaridade->values();

        // Paleta de cores (pode expandir ou deixar o Chart.js repetir)
        $backgroundColor = [
            '#36A2EB', 
            '#FF6384', 
            '#FFCE56', 
            '#4BC0C0', 
            '#9966FF', 
            '#4B5C', 
            '#A0A0A0'
        ];

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $backgroundColor
                
                ]
            ]
        ], 200);
    }

    public function barFaixaIdade()
    {
        try {
            $curso = optional(Auth::user()->militar)->curso_id;

            if (!$curso) {
                return response()->json([
                    'labels' => [],
                    'datasets' => [['data' => [], 'backgroundColor' => []]],
                    'message' => 'Usuário não possui curso vinculado.'
                ]);
            }

            $idadeFaixas = DadosMilitar::leftJoin(
                'militars', 
                'dados_militars.militar_id', 
                '=', 
                'militars.id'
            )
                ->where('militars.pgrad_id', 22)
                ->where('militars.curso_id', $curso)
                ->where('militars.curso_id', '<>', 28)
                ->selectRaw("
                    CASE
                        WHEN dados_militars.data_nascimento IS NULL 
                            THEN 'Não Preencheu'
                        WHEN TIMESTAMPDIFF(
                                YEAR, 
                                dados_militars.data_nascimento, 
                                CURDATE()
                            ) BETWEEN 18 AND 25 
                            THEN '18-25 ANOS'
                        WHEN TIMESTAMPDIFF(
                                YEAR, 
                                dados_militars.data_nascimento, 
                                CURDATE()
                            ) BETWEEN 26 AND 30 
                            THEN '26-30 ANOS'
                        WHEN TIMESTAMPDIFF(
                                YEAR, 
                                dados_militars.data_nascimento, 
                                CURDATE()
                            ) BETWEEN 31 AND 35 
                            THEN '31-35 ANOS'
                        WHEN TIMESTAMPDIFF(
                                YEAR, 
                                dados_militars.data_nascimento, 
                                CURDATE()
                            ) BETWEEN 36 AND 40 
                            THEN '36-40 ANOS'
                        WHEN TIMESTAMPDIFF(
                                YEAR, 
                                dados_militars.data_nascimento, 
                                CURDATE()
                            ) BETWEEN 41 AND 45 
                            THEN '41-45 ANOS'
                        WHEN TIMESTAMPDIFF(
                                YEAR, 
                                dados_militars.data_nascimento, 
                                CURDATE()
                            ) >= 46 
                            THEN '46+ ANOS'
                    END AS faixa_idade,
                    COUNT(*) AS total

                ")
                ->groupByRaw("faixa_idade")
                ->pluck('total', 'faixa_idade');

            // Garantir todas as faixas
            $todasFaixas = [
                '18-25 ANOS',
                '26-30 ANOS',
                '31-35 ANOS',
                '36-40 ANOS',
                '41-45 ANOS',
                '46+ ANOS',
                'Não Preencheu'
            ];
            foreach ($todasFaixas as $faixa) {
                if (!isset($idadeFaixas[$faixa])) {
                    $idadeFaixas[$faixa] = 0;
                }
            }

            // Ordenar
            $idadeFaixas = 
                collect($todasFaixas)->mapWithKeys(
                    function($faixa) use ($idadeFaixas) {
                        return [$faixa => $idadeFaixas[$faixa]];
                    }
                );

            return response()->json([
                'labels' => $idadeFaixas->keys(),
                'datasets' => [
                    [
                        'data' => $idadeFaixas->values(),
                        'backgroundColor' => [
                            '#36A2EB',
                            '#FF6384',
                            '#FFCE56',
                            '#4BC0C0',
                            '#9966FF',
                            '#A0A0A0',
                            '#FF9F40'
                        ]
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'labels' => [],
                'datasets' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

   public function pieSexo()
    {
        try {
            $curso = optional(Auth::user()->militar)->curso_id;

            if (!$curso) {
                return response()->json([
                    'labels' => [],
                    'datasets' => [['data' => [], 'backgroundColor' => []]],
                    'message' => 'Usuário não possui curso vinculado.'
                ]);
            }

            $sexo = Militar::where('pgrad_id', 22)
                ->where('curso_id', $curso)
                ->where('curso_id', '<>', 28)
                ->selectRaw("
                    CASE
                        WHEN sexo = 'm' THEN 'Masculino'
                        WHEN sexo = 'f' THEN 'Feminino'
                        
                    END AS sexo_label
                ")
                ->selectRaw('COUNT(*) AS total')
                ->groupBy('sexo_label')
                ->pluck('total', 'sexo_label');

            // Garantir todas as opções
            $todasOpcoes = ['Masculino','Feminino'];
            foreach ($todasOpcoes as $opcao) {
                if (!isset($sexo[$opcao])) {
                    $sexo[$opcao] = 0;
                }
            }

            // Ordenar
            $sexo = 
                collect($todasOpcoes)->mapWithKeys(
                    function($opcao) use ($sexo) {
                        return [$opcao => $sexo[$opcao]];
                    }
                );

            return response()->json([
                'labels' => $sexo->keys(),
                'datasets' => [
                    [
                        'data' => $sexo->values(),
                        'backgroundColor' => ['#36A2EB', '#FF6384', '#FFCE56']
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'labels' => [],
                'datasets' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
