<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\TemplateProcessor;
use NumberToWords\NumberToWords;
use Barryvdh\DomPDF\Facade as PDF;
use App\Helpers\OrdinalHelper;
use App\Helpers\DateTranslator;
use Illuminate\Support\Facades\Log;
use App\Aac;
use App\User;
use App\Militar;
use App\Fato;
use App\MatriculaAac;
use App\Mensagem;
use App\ResponsavelPelotao;
use App\HistoricoFato;
use App\Models\Comandante;
use App\Models\UltimaAcac;
use Carbon\Carbon;
use DateTime;

class AacController extends Controller
{
  public function index(Request $request)
  {
    if (Gate::denies('read-aac')) {
      abort(403, 'Unauthorized');
    }

    $rota = 'aacs';

    // Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulário para selecionar o curso desejado
    $user = Auth::user();
    $curso = $user->militar->curso_id ?? $request->curso;

    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }

    // Seleciona os militares com pgrad_id 22 e curso_id correspondente
    $militares = Militar::select('militars.id', 'users.nome', 'users.nro_policia')
      ->join('users', 'militars.user_id', '=', 'users.id')
      ->where('militars.pgrad_id', 22)
      ->where('militars.curso_id', $curso)
      ->get();

    // Seleciona os aacs do curso específico
    $aacs = Aac::where('curso_id', $curso)->orderBy('id', 'desc')->get();
    

    return view('aac.aacs', compact('aacs', 'militares'));
  }


    public function pelotao_acac(Request $request)
    {

        $user = Auth::user();
        $rota = 'select-ministrantes';

        if ($user->militar && $user->militar->curso_id) {
            $curso = $user->militar->curso_id;
        } else {
            $curso = $request->curso;
        }

        if (!$curso) {
            return view('util/curso_select', compact('rota'));
        }

        $aac_id = $request->id;
                
       $nomes = DB::table('users')
            ->join('militars', 'militars.user_id', '=', 'users.id')
            ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
            ->join('matricula_aacs', 'matricula_aacs.fato_id', '=', 'fatos.id')
            ->where('matricula_aacs.aac_id', $aac_id)
            ->distinct()
            ->select('users.id', 'users.nome')
            ->get();

        return response()->json($nomes);

    }

    public function os_acac(Request $request)
    {

        // Log::info('Entrou na função os_acac');
        // Log::info('Payload recebido', $request->all());
        // Log::info('Payload JSON', $request->json()->all());

      

        
        if (Gate::denies('create-aac'))
            abort(403, 'Unauthorized');

        $rota = 'new-aac';

        /*
            Seleciona o curso que o militar está ligado, se não estiver ligado 
            a nenhum curso mostra o formulario para selecionar o curso desejado.
        */

        $user = Auth::user();
        /*
          para liberar acesso a todos os cursos o militar nao deve estar ligado
          a nenhum curso, ou seja na tabela militar coluna curso_id = null.
        */
        if ($user->militar != null && $user->militar->curso_id != null) { 
            $curso = $user->militar->curso_id;
        } else {
            $curso = $request->curso;
        }
        if ($curso == null) {
            return view('util/curso_select', compact('rota'));
        }

        $templatePath = storage_path('app/public/modelos_os/osv_acac.docx');
    
        // Verifica se o arquivo modelo existe
        if (!file_exists($templatePath)) {
            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Modelo de documento não encontrado'
            ], 
            404);
        }

        try {
            // Obtém os dados do JSON recebido
            $dados = $request->json()->all();

            // Log::info('Dados recebidos da view:', $dados);
            

          
            // Verifica se existem dados
            if (empty($dados)) {
                return response()->json([
                  'status' => 'erro',
                  'mensagem' => 'Nenhum dado recebido'
                ],  
                400);
            }

            $num_total_cfs = Militar::where('pgrad_id', 22)
                ->where('curso_id', '!=', 28)
                ->count();



            $data = new DateTime($dados['data_acac']);
            // $dataFormatada = $data->format("d/m/Y");
            list($h, $m) = explode(':', $dados['hora_acac_inicial']);
            $horaFormatada = $h . $m;


            $hora_inicial = new DateTime($dados['hora_acac_inicial']);
            $hora_inicial_formatada = $hora_inicial->format('H\hi\m\i\n');
            $hora_final = new DateTime($dados['hora_acac_final']);
            $hora_final_formatada = $hora_final->format('G\hi\m\i\n');

            // Calcula a diferença (diração em horas da acac)
            $intervalo = $hora_inicial->diff($hora_final);
            
            $duracao_acac = 
                sprintf('%02dh%02dmin', $intervalo->h, $intervalo->i);


                
            $data_formatada_completa = 
                $data->format('d') .
                $horaFormatada .
                DateTranslator::tradutor_mes($data->format('M')) .
                $data->format('y') . '-' .
                DateTranslator::tradutor_dia(substr($data->format('l'), 0, 3));


            // Informa quantos discentes estão devendo negativas (revisar a query)
            $negativas_semanal = Militar::join(
                'fatos', 'fatos.comunicado_id', '=', 'militars.id'
            )
                ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
                ->leftJoin(
                    'matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id'
                )
                ->where('fatos.status_fato_id', 6)
                ->where('fatos.tipo_fato_id', 2)
                ->where('militars.pgrad_id', 22)
                ->where('pelotaos.curso_id', $curso)
                ->whereNull('matricula_aacs.id')
                ->withTrashed()
                ->distinct('militars.user_id')
                ->count('militars.user_id');



            $numberToWords = new NumberToWords();
            $num_ordinal = $numberToWords->getNumberTransformer('pt_BR');

            // $num_ordinal->toWords(123); // "cento e vinte e três"


            // Cria o processador de template
            $templateProcessor = new TemplateProcessor($templatePath);
            
            
            $templateProcessor->setValue(
                'num_os', $dados['num_os'] ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'data_formatada', 
                $data_formatada_completa ?? '---'
            );

            $templateProcessor->setValue(
                'acac_num_ordinal',
                ucwords(OrdinalHelper::cardinalParaOrdinal(
                    $num_ordinal->toWords(Aac::count()),
                    'feminino'
                    )
                )
            );
            
            $templateProcessor->setValue(
                'ano', $data->format('Y') ?? '[Preencher Manualmente]'
            );
            
            /*
                TODOS ESSES DADOS DEVERÃO SER ENCONTRADOS PREVIAMENTE NO BANCO 
                    DE DADOS 
                (CRIAR UMA TABELA QUE IRÁ ARMAZENAR O CADASTRO DA ÚLTIMA O.S.
                    GERADA...)
                - CRIAR UM MECANISMO NO FINAL DESTE MÉTODO PARA ARMAZENAR OS 
                    DADOS NO BANCO DE DADOS.
            */

            $ultima_acac = UltimaAcac::get_ultimo();
            
            //  removido devido a mudanças. (solicitação da P3)
            // $templateProcessor->setValue(
            //     'num_os_anterior', 
            //     $ultima_acac->ordem_servico ?? '[Preencher Manualmente]'
            // );


            $data_acac_anterior = new DateTime($ultima_acac->data);
            $data_formatada_acac_anterior = 
                $data_acac_anterior->format('d') .
                DateTranslator::tradutor_mes(
                    $data_acac_anterior->format('M')
                ) .
                $data_acac_anterior->format('y') . '-' .
                DateTranslator::tradutor_dia(
                    substr($data_acac_anterior->format('l'), 0, 3)
                );
            
            //-----------------------------------------------------------------
            //  removido devido a mudanças. (solicitação da P3)
            //-----------------------------------------------------------------
            // $templateProcessor->setValue(
            //     'data_acac_anterior_formatada', 
            //     $data_formatada_acac_anterior ?? '[Preencher Manualmente]'
            // );
            
            // $hora_inicio_acac_anterior = 
            //     new DateTime($ultima_acac->hora_inicio);

            // $templateProcessor->setValue(
            //     'hora_inicio_acac_anterior', 
            //     $hora_inicio_acac_anterior->format('H\hi\m\i\n')  
            //         ?? '[Preencher Manualmente]'
            // );

            // $hora_final_acac_anterior = new DateTime($ultima_acac->hora_final);
            // $templateProcessor->setValue(
            //     'hora_final_acac_anterior', 
            //     $hora_final_acac_anterior->format('H\hi\m\i\n') 
            //         ?? '[Preencher Manualmente]'
            // );
            
            // $templateProcessor->setValue(
            //     'efetivo_acac_anterior', 
            //     $ultima_acac->efetivo . 
            //         ' (' . $num_ordinal->toWords($ultima_acac->efetivo) .')'
            //             ?? '[Preencher Manualmente]'
            // );
            //-----------------------------------------------------------------
            

            $templateProcessor->setValue(
                'num_total_cfs', 
                $num_total_cfs . 
                ' (' . $num_ordinal->toWords($num_total_cfs) .')' 
                    ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'anotados_semana', 
                $negativas_semanal . 
                ' (' . $num_ordinal->toWords($negativas_semanal) .')' 
                    ?? '[Preencher Manualmente]'
            );

            $templateProcessor->setValue(
                'hora_inicio_acac', 
                $hora_inicial_formatada ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'hora_final_acac', 
                $hora_final_formatada ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'ano_resumido', $data->format('y') ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'duracao_acac', $duracao_acac ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'fardamento_acac', 
                $dados['fardamento_acac'] ?? '---'
            );



            $comandante = 
                Comandante::buscar_por_id(1)->nome_completo . ', ' .
                Comandante::buscar_por_id(1)->pgrad;

            $sub_comandante =
                Comandante::buscar_por_id(2)->nome_completo . ', ' .
                Comandante::buscar_por_id(2)->pgrad;

           

            $comte_responsavel = 
                filter_var(
                    $request->input('comte_responsavel', false), 
                    FILTER_VALIDATE_BOOLEAN
                );

            $templateProcessor->setValue(
                'responsavel_comando',
                $comte_responsavel ? $sub_comandante : $comandante
            );

            $templateProcessor->setValue(
                'funcao_comte',
                $comte_responsavel ? 'Resp. p/ Comando' : 'Comandante'
            );

            $templateProcessor->setValue(
                'dia_acac', 
                $data->format('d')
                    ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'mes_acac', 
                strtoupper(DateTranslator::tradutor_mes($data->format('F')))
                    ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'ano', 
                $data->format('Y') 
                    ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'dia_semana_acac', 
                DateTranslator::tradutor_dia($data->format('l'))
                    ?? '[Preencher Manualmente]'
            );
            
            $templateProcessor->setValue(
                'hora_tabela_acac', 
                strtoupper($hora_inicial->format('H\hi\m\i\n'))
                    ?? '[Preencher Manualmente]'
            );

            
            //CONSTRÓI A TABELA DAS INSTRUÇÕES
            $temas = $request->input('tema_instrucao', []);
            $ministrantes = $request->input('ministrante_tema', []);
            // USAR QUANDO FOR IMPLEMENTADO A ESCOLHA DE TEMPO DAS INSTRUÇÕES.
            // $duracoes = $request->input('duracao_instrucao[]');
            $duracao = 20;

            // \Log::info("### DEBUG OS_ACAC ###");
            // \Log::info("Temas recebidos", $temas);
            // \Log::info("Ministrantes recebidos", $ministrantes);
            // \Log::info("Duracoes recebidas", $duracoes ?? []);
  
            // Define o início da primeira instrução 20 minutos após o início da ACAC
            $inicio = new DateTime($dados['hora_acac_inicial']);
            $inicio->modify('+20 minutes');

            $templateProcessor->setValue(
                "hora_final_chamada", 
                $inicio->format('H\hi') . 'min'
                    ?? '[Preencher Manualmente]'
            );

            $tempoAcumulado = 0;
            $contadorInstrucoes = 0;
            $aulasComIntervalos = [];

            $totalTemas = count($temas);


            if ($totalTemas > 0) {
                foreach ($temas as $index => $tema) {
                    // $duracao = isset($duracoes[$index]) ? intval($duracoes[$index]) : 20;
                    // $duracao = isset($duracoes[$index]) && is_numeric($duracoes[$index]) 
                    //     ? intval($duracoes[$index]) 
                    //     : 20;

                    // \Log::info("Processando tema $index", [
                    //     'tema' => $tema,
                    //     'ministrante_existe' => isset($ministrantes[$index]),
                    //     'ministrante_valor' => $ministrantes[$index] ?? null
                    // ]);

                    $fim = clone $inicio;
                    $fim->modify("+{$duracao} minutes");

                    $aulasComIntervalos[] = [
                        'intervalo' => $inicio->format('H\hi') . 
                        'min às ' . $fim->format('H\hi') . 'min',
                        'tema' => $tema ?: '',
                        'ministrante' => User::buscar_nome_por_id(
                            $ministrantes[$index]
                        ) ?? '-'
                    ];

                    $inicio = $fim;
                    $tempoAcumulado += $duracao;
                    $contadorInstrucoes++;

                    $instrucoesRestantes = $totalTemas - ($index + 1); // Quantas instruções faltam?

                    if (
                        ($contadorInstrucoes >= 3 || $tempoAcumulado >= 80) && 
                        $instrucoesRestantes > 0 // Só insere intervalo se ainda tiver instruções depois
                    ) {
                        $fimIntervalo = clone $inicio;
                        $fimIntervalo->modify("+20 minutes");

                        $aulasComIntervalos[] = [
                            'intervalo' => $inicio->format('H\hi') . 
                                'min às ' . $fimIntervalo->format('H\hi') . 'min',
                            'tema' => 'Intervalo',
                            'ministrante' => '-'
                        ];

                        $inicio = $fimIntervalo;
                        $tempoAcumulado = 0;
                        $contadorInstrucoes = 0;
                    }
                }
               
                $fimLiberacao = clone $inicio;
                $fimLiberacao->modify('+30 minutes');

                $aulasComIntervalos[] = [
                    'intervalo' => $inicio->format('H\hi') . 'min às ' .
                        $fimLiberacao->format('H\hi') . 'min',
                    'tema' => 'Chamada de liberação',
                    'ministrante' => 'Supervisor e fiscal'
                ];
            } else {
                $aulasComIntervalos[] = [
                    'intervalo' => '',
                    'tema' => '',
                    'ministrante' => ''
                ];

            }
            
            if(count($aulasComIntervalos) > 0) {
                \Log::info("Clonando linhas", [
                    'total' => count($aulasComIntervalos)
                ]);

                $templateProcessor->cloneRow(
                    'intervalo', 
                    count($aulasComIntervalos)
                    ?? '[Preencher Manualmente]'
                );

                \Log::info("cloneRow executado com sucesso");

                foreach ($aulasComIntervalos as $i => $aula) {
                    $index = $i + 1;
                    $templateProcessor->setValue(
                        "intervalo#$index", 
                        $aula['intervalo'] ?? "-"
                    );
                    $templateProcessor->setValue(
                        "tema#$index",
                        $aula['tema'] ?? "-"
                    );
                    $templateProcessor->setValue(
                        "ministrante#$index", 
                        $aula['ministrante'] ?? "-"
                    );
                }
            }
        

            //CONSTRÓI A TABELA DA ACAC
            $dados_acac = $this->getDadosAAC((int) $dados['aac_id']);
            $militaresEscalados = $dados_acac->militaresEscalados;
            $templateProcessor->setValue(
                'total_escalados', 
                count($militaresEscalados)
                    ?? '[Preencher Manualmente]'
            );

            $templateProcessor->cloneRow(
                'num_row', 
                count($militaresEscalados)
            );

            foreach ($militaresEscalados as $index => $linha) {
                $i = $index + 1;

                $templateProcessor->setValue(
                    "num_row#$i", 
                    $i ?? '[Preencher Manualmente]'
                );

                $templateProcessor->setValue(
                    "nro_pm#$i", 
                    $linha->user->nro_policia ?? '[Preencher Manualmente]'
                );

                $templateProcessor->setValue(
                    "pg#$i", 
                    $linha->pgrad->sigla ?? '[Preencher Manualmente]'
                );

                // $nomeUser = $linha->user->nome ?? '';
                $templateProcessor->setValue(
                    "nome_completo#$i", 
                    $linha->nome_completo ?? '[Preencher Manualmente]'
                );
                $templateProcessor->setValue("funcao#$i", 'ACAc');
            }


            $outputFile = 'os_acac_' . ($dados['num_os'] ?? 'temp') . '.docx';
            $outputPath = storage_path('app/public/modelos_os/' . $outputFile);

            $templateProcessor->saveAs($outputPath);

            // Salva os dados da acac atual na tabela ultima_acacs.
            // UltimaAcac::salvarUltimaAcac([
            //     'ordem_servico'   => $dados['num_os'],
            //     'data'            => $dados['data_acac'],
            //     'hora_inicio'     => $dados['hora_acac_inicial'],
            //     'hora_final'      => $dados['hora_acac_final'],
            //     'efetivo'         => count($militaresEscalados),
            // ]);


            // Log de teste.
            // \Log::info("### DEBUG FINAL OS_ACAC ###", [
            //     'arquivo' => $outputPath ?? null,
            //     'existe' => isset($outputPath) && file_exists($outputPath)
            // ]);



            return response()->download($outputPath, $outputFile)
                ->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Erro ao processar o documento: ' . 
                    $e->getMessage()
            ], 500);
        }
    }
      

  public function listaDevendo()
  {
    if (Gate::denies('read-aac'))
      abort(403, 'Unauthorized');
    $user = Auth::user();
    if ($user->militar != null) {
      $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
      foreach ($queryPel as $p) {
        $pelotoes[] = $p->pelotao_id; // se não tem pega os pelotoes que é responsável
      }
    }

    if (!isset($pelotoes)) {
      $pelotoes = [];
    }

    $fatosDevendoAac = Fato::selectRaw('fatos.id, fatos.data_hora, fatos.comunicado_id')
      ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
      ->leftJoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->whereNull('matricula_aacs.fato_id')
      ->where('status_fato_id', 6)
      ->where('tipo_fato_id', 2)
      ->whereIn('pelotao_id', $pelotoes)
      ->orderBy('militars.pelotao_id', 'asc')
      ->orderBy('fatos.comunicado_id', 'asc')
      ->orderBy('fatos.data_hora', 'asc')
      ->get();
    $count = 1;
    return view('aac.devendo', compact('fatosDevendoAac', 'count'));
  }

  public function abonarAac($fato_id)
  {
    if (Gate::denies('abonar-aac'))
      abort(403, 'Unauthorized');
    $fato = Fato::find($fato_id);

    $h = new HistoricoFato();
    $h->antigo = $fato->status_fato_id;
    $h->novo = 7;
    $h->campo = 'status_fato_id';

    $h->user_id = Auth::user()->id;
    $h->fato_id = $fato->id;
    $h->save();

    $fato->status_fato_id = 7; //status aac abonada.
    $fato->save();

    return redirect()->back();
  }

  public function desabonarAac($fato_id)
  {
    if (Gate::denies('desabonar-aac'))
      abort(403, 'Unauthorized');
    $fato = Fato::find($fato_id);
    $h = new HistoricoFato();
    $h->antigo = $fato->status_fato_id;
    $h->novo = 6;
    $h->campo = 'status_fato_id';

    $h->user_id = Auth::user()->id;
    $h->fato_id = $fato->id;
    $h->save();
    $fato->status_fato_id = 6; //status aac abonada.
    $fato->save();

    return redirect()->back();
  }

  public function listaAbonadas(Request $request)
  {
    if (Gate::denies('read-aac-abonadas'))
      abort(403, 'Unauthorized');


    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $rota = 'lista-abonadas-aac';
    $user = Auth::user();
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    
    if ($curso == null) {
      return view('util/curso_select', compact('rota'));
    }

    $fatosAbonados = Fato::selectRaw('fatos.id, fatos.data_hora, fatos.comunicado_id')
      ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
      ->leftJoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->whereNull('matricula_aacs.fato_id')
      ->where('status_fato_id', 7)
      ->where('tipo_fato_id', 2)
      ->where('militars.curso_id', $curso)
      ->orderBy('militars.pelotao_id', 'asc')
      ->orderBy('fatos.comunicado_id', 'asc')
      ->orderBy('fatos.data_hora', 'asc')
      // ->get();
      ->distinct()->paginate(10);
    
    $count = 1;

    return view('aac.abonadas', compact('fatosAbonados', 'count'));
  }


  public function create(Request $request)
  {
    if (Gate::denies('create-aac'))
      abort(403, 'Unauthorized');

    $rota = 'new-aac';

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
    // Fim da seleção de curso

    $militares = Militar::selectRaw('fatos.id as fato_id, militars.id as id, militars.user_id, militars.pgrad_id, militars.pelotao_id, (SELECT count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->leftjoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('status_fato_id', 6)
      ->where('tipo_fato_id', 2)
      ->where('pgrad_id', 22)
      ->where('pelotaos.curso_id', '=', $curso)
      ->where('matricula_aacs.id', null)
      ->groupBy('user_id')
      ->withTrashed()
      ->get();
    return view('forms.create-aac', compact('militares', 'curso'));
  }

  public function store(Request $request)
  {
    if (Gate::denies('create-aac'))
      abort(403, 'Unauthorized');
    
    try {
      $user = Auth::user();
      DB::beginTransaction(); //marcador para iniciar transações
      $dadosAAC = [
        'id' => null,
        'data_hora' => $request->data . " " . $request->hora,
        'status_acc_id' => 4,
        'descricao' => $request->descricao,
        'observacoes' => null,
        'curso_id' => $request->curso
      ];
      DB::table('aacs')->insert($dadosAAC);
      $aac_id = DB::getPdo()->lastInsertId();
      // exit();
      foreach ($request->escalados as $fato_id) {
        $dados = [
          'id' => null,
          'fato_id' => $fato_id,
          'aac_id' => $aac_id,
        ];
        // var_dump($dados);
        // exit();
        DB::table('matricula_aacs')->insert($dados);
      }
      DB::commit(); //validar as transações
      return redirect()->route('edit-aac', ['id' => $aac_id])->with('success', 'AAC criada com sucesso!');
    } catch (\Exception $e) {
      DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
      return back()->with('msg', $e);
    }
  }

  private function getDadosAAC($id)
  {
    $user = Auth::user();
    $curso = $user->militar->curso_id;

    $dadosAAC = new \stdClass();
    $dadosAAC->aac = Aac::find($id);
    $dadosAAC->militares = Militar::selectRaw('fatos.id as fato_id, militars.id as id, militars.user_id, militars.pgrad_id, militars.pelotao_id, (SELECT distinct count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->leftjoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('status_fato_id', 6)
      ->where('tipo_fato_id', 2)
      ->where('pelotaos.curso_id', '=', $curso)
      ->whereRaw('matricula_aacs.id is null') //SE Não foi matriculado ou se a matricula foi cancelada
      ->groupBy('user_id')
      ->get();


    $dadosAAC->militaresEscalados = Militar::selectRaw('fatos.id as fato_id, militars.nome_completo, militars.id as id, militars.user_id, militars.pgrad_id, militars.pelotao_id, matricula_aacs.id as matricula_id, matricula_aacs.funcao_pm as funcao_pm, (SELECT count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->join('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('pelotaos.curso_id', '=', $curso)
      ->where('matricula_aacs.aac_id', $id)
      ->where('matricula_aacs.deleted_at', null)
      ->groupBy('user_id')
      ->get();

    // exit();

    $id_escalados = [];
    foreach ($dadosAAC->aac->matriculas as $mat) {
      $id_escalados[] = $mat->fato->comunicado_id;
    }
    $dadosAAC->id_escalados = $id_escalados;
    //print_r ($dadosAAC->militares->count());
    return $dadosAAC;
  }

  public function getPDF($id)
  {
    $dadosAAC = $this->getDadosAAC($id);
    $aac = $dadosAAC->aac;
    $militares = $dadosAAC->militares;
    $id_escalados = $dadosAAC->id_escalados;
    $militaresEscalados = $dadosAAC->militaresEscalados;
    $count = 1;
    $pdf = PDF::loadView('pdf.aac', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
    return $pdf->stream();
  }

  public function edit($id)
  {
    if (Gate::denies('read-aac'))
      abort(403, 'Unauthorized');

    $dadosAAC = $this->getDadosAAC($id);

    $aac = $dadosAAC->aac;
    $militares = $dadosAAC->militares;
    $id_escalados = $dadosAAC->id_escalados;
    $militaresEscalados = $dadosAAC->militaresEscalados;


    if ($aac->status_acc_id == 1) { //se status for aberta
      return view('forms.edit-aac', compact('militares', 'aac', 'id_escalados', 'militaresEscalados'));
    } elseif ($aac->status_acc_id == 4) { //se status for revisão
      $count = 1;
      return view('aac.revisao', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
    } elseif ($aac->status_acc_id == 3) { //se status for cancelada
      $count = 1;
      return view('aac.cancelada', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
    } elseif ($aac->status_acc_id == 2) { //retornar visão
      $count = 1;
      return view('aac.view', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
    } else {
      $pdf = PDF::loadView('pdf.aac', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
      return $pdf->stream();
    }
  }

  public function update(Request $request, $id)
  {

    if (Gate::denies('edit-aac'))
      abort(403, 'Unauthorized');
    try {
      // $user = Auth::user();
      DB::beginTransaction(); //marcador para iniciar transações

      $aac = Aac::find($id);
      $aac->data_hora = $request->data . " " . $request->hora;
      $aac->descricao = $request->descricao;
      $aac->status_acc_id = 4;
      $aac->save();
      // print_r($aac->data_hora);

      // exit();
      //Rollback nos que não estão escalados
      foreach ($aac->matriculas as $mat) {  //Percorrer matriculas antigas para verificar se fato ainda está matriculado na acc
        if (!in_array($mat->fato_id, $request->escalados)) { //testa se não está matriculado, se não tiver o status do fato deverá voltar para 6 "devendo acc" e a matricula excluida;
          $fato = $mat->fato;
          $fato->status_fato_id = 6;
          $fato->save();
          $mat->forceDelete();
        }
      }

      //escala os novos
      foreach ($request->escalados as $escalar) { //Percorre a nova lista de escalados
        if (!$aac->matriculas->contains('fato_id', $escalar)) {
          // $fato = Fato::find($escalar);
          // $fato->status_fato_id = ; //escalado para ACC

          $mat = new MatriculaAac();
          $mat->fato_id = $escalar;
          $mat->aac_id = $aac->id;
          $mat->save();
        }
      }

      DB::commit(); //validar as transações
      return redirect()->route('edit-aac', ['id' => $id])->with('success', 'AAC atualizada com sucesso!');
      //return redirect('/aac')->with('success', 'AAC atualizada com sucesso!');
    } catch (\Exception $e) {
      DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
      return back()->with('msg', $e);
    }
  }

  public function viewACC($id)
  {
    // if(Gate::allows('create-aac')){
    //   $aac = AAC::find($id);
    //   $aac->status_acc_id = 1;
    //   $aac->save();
    //   return redirect()->route('edit-aac', ['id' => $id])->with('success', 'AAC aberta com sucesso!');
    // }else{
    //   abort(403, 'Permissão negada.');
    // }

  }

  public function abrirACC($id)
  {
    if (Gate::denies('edit-aac'))
      abort(403, 'Unauthorized');
    $aac = AAC::find($id);
    $aac->status_acc_id = 1;
    $aac->save();
    return redirect()->route('edit-aac', ['id' => $id])->with('success', 'AAC aberta com sucesso!');
  }

  public function fecharACC(Request $request, $id)
  {
    if (Gate::denies('edit-aac'))
      abort(403, 'Unauthorized');
    try {
      DB::beginTransaction();
      $envio = $request->query('envio');
      $user = Auth::user();
      $aac = AAC::find($id);
      $aac->status_acc_id = 2; //seta o status para fechada
      $aac->save();

      # -- A PARTE COMENTADA ENVIA MENSAGEM PARA OS USUÁRIOS QUE ESTÃO NA ACAc. --
      if($envio) {
        foreach ($aac->matriculas as $mat) {  //Percorrer matriculas antigas para verificar se fato ainda está matriculado na acc
          $link = route('view-fato', ['id' => $mat->fato->id]);
          $msg = new Mensagem();
          $msg->assunto = "AAC - Atividade de Adequação de Comportamento";
          $msg->texto = "
             Você foi escalado para AAC - Atividade de Adequação de Comportamento, prevista para a data " . $aac->data_hora->format('d/m/Y H:i') . ".<br><br>

             Lista gerada pelo " . $user->militar->pgrad->sigla . " PM " . $user->nome . ', devido ao fato gerado no dia <a href="' . $link . '">' . $mat->fato->data_hora->format('d/m/Y H:i') . "</a>
             ";
          $msg->destinatario_id = $mat->fato->comunicado_id;
          $msg->remetente_id = $user->militar->id;
          $msg->save();
        }
      }
      
      // DB::rollback();
      
      DB::commit();
      return redirect()->route('edit-aac', ['id' => $id])->with('success', 'AAC fechada com sucesso!');

    } catch (\Exception $e) {
      DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
      return back()->with('msg', $e);
    }
  }

  public function atualizaFuncaoPM(Request $request)
  {
    if (Gate::allows('edit-aac')) {

      $mat = MatriculaAac::find($request->matricula_id);
      MatriculaAac::where('aac_id', $mat->aac_id)
        ->update(['funcao_pm' => 0]);

      $mat->funcao_pm = $request->funcao_pm;
      $mat->save();

      return response()->json([
        'msg' => 'OK ' . $mat->funcao_pm
      ], 201);
    } else {
      return response()->json([
        'msg' => 'Permissão negada.'
      ], 403);
    }

  }

  public function retirarMilitar(Request $request)
  {
    if (Gate::allows('super-user')) {

      $mat = MatriculaAac::find($request->matricula_id);
      $mat->delete();

      return response()->json([
        'msg' => 'OK '
      ], 201);
    } else {
      return response()->json([
        'msg' => 'Permissão negada.'
      ], 403);
    }

  }

  public function retirarAbonarMilitar(Request $request) //retira o militar da lista da aac e abona a CFA
  {
    if (Gate::allows('super-user')) {

      $mat = MatriculaAac::find($request->matricula_id);
      $fato_id = $mat->fato_id;
      $mat->delete();
      $this->abonarAac($fato_id);
      return response()->json([
        'msg' => 'OK '
      ], 201);
    } else {
      return response()->json([
        'msg' => 'Permissão negada.'
      ], 403);
    }

  }

  public function cancelarACC($id)
  {

    if (Gate::allows('cancelar-aac')) {
      try {
        DB::beginTransaction();
        $matriculas = MatriculaAac::where('aac_id', $id)->get();
        foreach ($matriculas as $mat) {
          $mat->forceDelete();
        }
        $aac = Aac::find($id);
        $aac->status_acc_id = 3; //status acc cancelada;
        $aac->save();
        DB::commit(); //Mudar para commit
        return response()->json([
          'msg' => 'Cancelada com sucesso!'
        ], 200);
      } catch (\Exception $e) {
        DB::rollback();
        return response()->json([
          'msg' => 'Erro ao executar SQL'
        ], 500);
      }
    } else {
      return response()->json([
        'msg' => 'Permissão negada.'
      ], 403);
    }

  }

  public function aacEspecial(Request $request, $id)
  {
    $aacId = $request['aac_id'];
    $militarId = $request['militar'];

    $user = Auth::user();
    $curso = $user->militar->curso_id;

    $data = Carbon::now();

    $militaresEscalados = Militar::selectRaw('fatos.id as fato_id, militars.nome_completo, militars.id as id, militars.user_id, militars.pgrad_id, militars.pelotao_id, matricula_aacs.id as matricula_id, matricula_aacs.funcao_pm as funcao_pm, (SELECT count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id) WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->join('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('pelotaos.curso_id', '=', $curso)
      ->where('matricula_aacs.aac_id', $aacId)
      ->whereNull('matricula_aacs.deleted_at')
      ->groupBy('user_id')
      ->get();

    $militarExists = $militaresEscalados->contains('id', $militarId);

    if ($militarExists) {
      return redirect()->back()->with('info', 'O militar selecionado já está escalado nessa AAC.');
    } else {
      DB::beginTransaction();
      try {
        $fato = [
          'id' => null,
          'comunicado_id' => $militarId,
          'tipo_fato_id' => 2,
          'comunicante_id' => 2000,
          'testemunha_id' => null,
          'data_hora' => $data,
          'local' => 'EFAS',
          'descricao' => 'AAC extraordinária gerada pela SAdm.',
          'interpelacao_comunicante' => null,
          'pergunta_comunicante' => null,
          'resposta_comunicante' => null,
          'observacoes' => 'Fato extraordinário gerado sob ordem da SADm.',
          'status_fato_id' => 6,
          'despachante_id' => 2000,
          'data_despacho' => $data,
        ];

        DB::table('fatos')->insert($fato);
        DB::commit();

        $this->vincularAAC($aacId, $data, $militarId);

        return redirect()->back()->with('success', 'Militar adicionado com sucesso!');
      } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Erro ao adicionar militar: ' . $e->getMessage());
      }
    }
  }

  public function vincularAAC($aacID, $data, $comunicado_id)
  {
    DB::beginTransaction();

    $fato = Fato::where('comunicado_id', '=', $comunicado_id)
      ->where('data_hora', '=', $data)
      ->where('data_despacho', '=', $data)
      ->where('descricao', '=', 'AAC extraordinária gerada pela SAdm.')
      ->where('local', '=', 'EFAS')
      ->where('comunicante_id', '=', 2000)
      ->where('despachante_id', '=', 2000)
      ->where('tipo_fato_id', '=', 2)
      ->where('status_fato_id', '=', 6)
      ->latest()
      ->first();

    if ($fato) {
      $mat = new MatriculaAac();
      $mat->fato_id = $fato->id;
      $mat->aac_id = $aacID;
      $mat->save();
    }

    DB::commit();
  }

  public function getDevendoAcac(Request $request) {

    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $user = Auth::user();
    if ($user->militar != null && $user->militar->curso_id != null) { //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
      $curso = $user->militar->curso_id;
    } else {
      $curso = $request->curso;
    }
    // Analisar o if abaixo
    // if ($curso == null) {
    //   return view('util/curso_select', compact('rota'));
    // }

    // Fim da seleção de curso

    $militares = Militar::selectRaw('fatos.id as fato_id, militars.id as id, militars.user_id, militars.nome_completo, militars.pgrad_id, militars.pelotao_id, (SELECT count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->leftjoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('status_fato_id', 6)
      ->where('tipo_fato_id', 2)
      ->where('pgrad_id', 22)
      ->where('pelotaos.curso_id', '=', $curso)
      ->where('matricula_aacs.id', null)
      ->groupBy('user_id')
      ->withTrashed()
      ->get();
    
    // return view('forms.create-aac', compact('militares', 'curso'));
    // $dadosAAC = $this->getDadosAAC(297);
    // $aac = $dadosAAC->aac;
    // $militares = $dadosAAC->militares;
    // $id_escalados = $dadosAAC->id_escalados;
    // $militaresEscalados = $dadosAAC->militaresEscalados;
    $count = 1;

    $pdf = PDF::loadView('pdf.devendoAcac', compact('militares', 'curso', 'count'));
    return $pdf->stream();
  }
}