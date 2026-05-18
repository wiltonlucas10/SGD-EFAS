<?php

namespace App\Http\Controllers;
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Ata;
use App\Curso;
use App\Militar;
use App\User;

class AtaController extends Controller
{
    public function index(Request $request)
    {
        if(Gate::denies('read-ata')) abort(403, 'Unauthorized');
        $rota = 'atas';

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

        $atas = Ata::where('curso_id', $curso)->orderBy('id', 'desc')->get();
        return view('ata.atas', compact('atas'));
    }

    public function create(Request $request)
    {
        if(Gate::denies('create-ata')) abort(403, 'Unauthorized');

        $rota = 'new-ata';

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

        return view('forms.create-ata', compact('curso'));
    }

    public function store(Request $request)
    {

        
        if(Gate::denies('create-ata')) abort(403, 'Unauthorized');
    
        try{
            $user = Auth::user();
            $currentDate = new DateTime();
            // $currentDateString = $currentDate->format('Y-m-d H:i:s');
        
            DB::beginTransaction(); //marcador para iniciar transações

            $dadosATA = [
                'num_ata' => $request->num_ata,
                'curso_id' => $request->curso,
                'redator_id' => $user->id,
                'supervisor1_id' => $request->supervisor1,
                'supervisor2_id' => $request->supervisor2,
                'fiscal_id' => $request->fiscal,
                'local' => $request->local,
                'data' => $request-> data,
                'hora_inicial' => $request->hora_inicial,
                'hora_final' => $request->hora_final,
                'descricao' => $request->descricao,
                'conteudo' => $request->conteudo,
                'data_proxima_chamada' => $request->data_proxima_chamada,
                'hora_proxima_chamada' => $request->hora_proxima_chamada,
                'fardamento' => $request->fardamento,
                'local_proxima_chamada' => $request->local_proxima_chamada,
                'proximo_fiscal_id' => $request->proximo_fiscal,
                'proximo_supervisor1_id' => $request->proximo_supervisor1,
                'proximo_supervisor2_id' => $request->proximo_supervisor2,
                'instrucao' => $request->instrucao,
            ];

            DB::table('atas')->insert($dadosATA);
            $ata_id = DB::getPdo()->lastInsertId();

            DB::commit(); //validar as transações
            // return redirect()->route('edit-ata', ['id' => $ata_id])
            //     ->with('success', 'ATA criada com sucesso!');
            return redirect()->route('atas')
                ->with('success', 'ATA criada com sucesso!');
        }catch (\Exception $e) {
            DB::rollback();

            Log::error('❌ Erro ao criar ATA', [
                'mensagem' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'dados' => $request->all()
            ]);

            return back()->with('msg', 'Erro ao criar ATA: '.$e->getMessage());
        }

    }

    // public function edit($id)
    // {
    //     if(Gate::denies('read-ata')) abort(403, 'Unauthorized');

    //     $dadosATA = $this->getDadosATA($id);
    //     $ata = $dadosATA->ata;

    //     $curso = Curso::find($ata->curso_id);
    //     // $orador = Militar::find($ata->orador_id);

    //     // return view('forms.edit-ata', compact('ata', 'curso', 'orador'));
    //     return view('forms.edit-ata', compact('ata', 'curso'));
    // }

    public function edit($id)
    {
        if (Gate::denies('read-ata')) abort(403, 'Unauthorized');

        $dadosATA = $this->getDadosATA($id);
        $ata = $dadosATA->ata;

        if (!$ata) {
            return redirect()->route('atas')->with('error', 'Ata não encontrada.');
        }

        $curso = Curso::find($ata->curso_id);

        return view('forms.edit-ata', compact('ata', 'curso'));
    }





    private function getDadosATA($id){
        $dadosATA = new \stdClass();
        $dadosATA->ata = Ata::find($id);
        return $dadosATA;
    }

    public function update(Request $request, $id)
    {
        if(Gate::denies('edit-ata')) abort(403, 'Unauthorized');

        $user = Auth::user();
        if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
            $curso = $user->militar->curso_id;
        }else{
        $curso = $request->curso;
        }
        if($curso == null){
            return view('util/curso_select', compact('rota'));
        }

        try{
            DB::beginTransaction();
            $ata = Ata::find($id);

            // $ata->descricao = $request->descricao;           
            // $ata->conteudo = $request->conteudo;

            $ata->num_ata = $request->num_ata;
            $ata->curso_id = $request->curso;
            $ata->redator_id = $user->id;
            $ata->supervisor1_id = $request->supervisor1;
            $ata->supervisor2_id = $request->supervisor2;
            $ata->fiscal_id = $request->fiscal;
            $ata->local = $request->local;
            $ata->data = $request-> data;
            $ata->hora_inicial = $request->hora_inicial;
            $ata->hora_final = $request->hora_final;
            $ata->descricao = $request->descricao;
            $ata->conteudo = $request->conteudo;
            $ata->data_proxima_chamada = $request->data_proxima_chamada;
            $ata->hora_proxima_chamada = $request->hora_proxima_chamada;
            $ata->fardamento = $request->fardamento;
            $ata->instrucao = $request->instrucao;
            $ata->local_proxima_chamada = $request->local_proxima_chamada;
            $ata->proximo_fiscal_id = $request->proximo_fiscal;
            $ata->proximo_supervisor1_id = $request->proximo_supervisor1;
            $ata->proximo_supervisor2_id = $request->proximo_supervisor2;

            $ata->save();
            DB::commit();
            
            return redirect()->route('edit-ata', ['id' => $id])->with('success', 'Ata atualizada com sucesso!');
            //return redirect('/ata')->with('success', 'Ata atualizada com sucesso!');
        }catch(\Exception $e){
            DB::rollback();
            return back()->with('msg', $e);
        }
    }

    private function getHourPadrao($dateString)
    {
        $date = new DateTime($dateString);
        $formattedDate = $date->format('d \de F \de Y');
        $portugueseMonths = array(
            'January' => 'janeiro',
            'February' => 'fevereiro',
            'March' => 'março',
            'April' => 'abril',
            'May' => 'maio',
            'June' => 'junho',
            'July' => 'julho',
            'August' => 'agosto',
            'September' => 'setembro',
            'October' => 'outubro',
            'November' => 'novembro',
            'December' => 'dezembro'
        );
        $formattedDate = str_replace('dAmerica/Sao_Paulo', 'de', $formattedDate);
        return $formattedDate = str_replace(array_keys($portugueseMonths), $portugueseMonths, $formattedDate);
    }

    public function buscarMilitar($id)
    {
        $resultado = DB::table('militars')
            ->join('users', 'militars.user_id', '=', 'users.id')
            ->join('pgrads', 'militars.pgrad_id', '=', 'pgrads.id')
            ->where('militars.id', $id)
            ->select(DB::raw("CONCAT(pgrads.sigla, ' ', users.nome) as nome_completo"))
            ->first();

        if (!$resultado) {
            return 'Militar não encontrado';
        }

        return $resultado->nome_completo;
    }

    public function formatarDataPersonalizada($dataISO)
    {
        if (empty($dataISO)) {
            return '';
        }

        try {
            $data = Carbon::parse($dataISO);

            $meses = [
                1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr',
                5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
                9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez'
            ];

            $diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

            $dia = $data->format('d');
            $mes = $meses[(int) $data->format('n')];
            $ano = $data->format('y');
            $semana = $diasSemana[$data->dayOfWeek];

            return "{$dia}{$mes}{$ano}-{$semana}";
        } catch (\Exception $e) {
            return $dataISO; // se houver erro, devolve a data original
        }
    }

    public function getPDF($id)
    {
        $dadosAta = $this->getDadosATA($id);
        $ata = $dadosAta->ata;
        
        // $conteudoWithBreaks = nl2br(e($ata->conteudo));
        // $paragraphs = explode('<br />', $conteudoWithBreaks);
        // $conteudo = '';
        
        // foreach ($paragraphs as $paragraph) {
        //     $conteudo .= '<p>' . $paragraph . '</p>';
        // }
        
$paragraphs = preg_split("/(\r\n|\n|\r){1,}/", $ata->conteudo);
$conteudo = '';

foreach ($paragraphs as $paragraph) {
    $paragraph = trim($paragraph);
    if ($paragraph !== '') {
        // Escapa só o texto interno, não a tag <p>
        $conteudo .= '<p style="text-align: justify; margin:0 0 1em 0;">' . htmlspecialchars($paragraph) . '</p>';
    }
}

        $dados = [
            'dataFormatada' => $this->formatarDataPersonalizada($ata->data),
            'dataFormatadaProximaChamada' => $this->formatarDataPersonalizada($ata->data_proxima_chamada),
            'supervisor1' => ucwords(strtolower($this->buscarMilitar($ata->supervisor1_id))),
            'supervisor2' => ucwords(strtolower($this->buscarMilitar($ata->supervisor2_id))),
            'fiscal' => ucwords(strtolower($this->buscarMilitar($ata->fiscal_id))),
            'proximo_supervisor1' => ucwords(strtolower($this->buscarMilitar($ata->proximo_supervisor1_id))),
            'proximo_supervisor2' => ucwords(strtolower($this->buscarMilitar($ata->proximo_supervisor2_id))),
            'proximo_fiscal' => ucwords(strtolower($this->buscarMilitar($ata->proximo_fiscal_id))),
            'conteudo' => $conteudo,
            'curso' => Curso::find($ata->curso_id),
            'redator' => User::find($ata->redator_id),
            'num_ata' => $ata->num_ata,
            'data' => $ata->data,
            'hora_inicial' => $ata->hora_inicial,
            'hora_final' => $ata->hora_final,
            'local' => $ata->local,
            'descricao' => $ata->descricao,
            'hora_proxima_chamada' => $ata->hora_proxima_chamada,
            'fardamento' => $ata->fardamento,
            'local_proxima_chamada' => $ata->local_proxima_chamada,
            'instrucao' => $ata->instrucao,
            'redator_pgrad' => User::buscar_pgrad_por_id($ata->redator_id),
            'redator_nome' => User::buscar_nome_por_id($ata->redator_id),
            'redator_nome_completo' => User::buscar_nome_completo_por_id($ata->redator_id)
        ];


        

        $pdf = \PDF::loadView('pdf.ata', compact('dados'));

        return $pdf->stream();
    }


    public function removerAta($id)
    {
        $ata = Ata::find($id);

        if (!$ata) {
            return redirect()->back()->with('error', 'Ata não encontrada.');
        }

        $ata->delete();
        
        return redirect()->back()->with('success', 'Ata removida com sucesso!');
    }

    public function filtroAtas(Request $request) 
    {
        $this->validate($request, [
            'filtro' => 'required|string',
        ]);

        $filtro = trim($request->input('filtro'));

        // Se o campo estiver vazio → mostra todas as atas
        if ($filtro === '') {
            $atas = \App\Ata::orderBy('data', 'desc')->paginate(20);
            return view('ata.atas', compact('atas', 'filtro'));
        }

        // Extrai frases entre aspas
        preg_match_all('/"([^"]+)"/u', $filtro, $matches);
        $frases = $matches[1] ?? [];

        // Função para escapar caracteres do LIKE
        $escapeLike = function ($term) {
            $term = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
            return preg_replace('/\s+/u', ' ', trim($term));
        };

        // Monta a query
        $query = \App\Ata::query();

        $query->where(function ($q) use ($frases, $escapeLike) {
            foreach ($frases as $frase) {
                $fraseEsc = mb_strtolower($escapeLike($frase), 'UTF-8');
                $q->orWhereRaw('LOWER(conteudo) LIKE ?', ["%{$fraseEsc}%"]);
            }
        });

        // Paginação
        $atas = $query->paginate(20)->appends($request->only('filtro'));

        // Retorna para a mesma view usada na listagem
        return view('ata.atas', compact('atas', 'filtro'));
    }



}