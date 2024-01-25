<?php

namespace App\Http\Controllers;
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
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
        $currentDateString = $currentDate->format('Y-m-d H:i:s');
        
        DB::beginTransaction(); //marcador para iniciar transações

        $dadosATA = [
        'id' => null,
        'descricao' => $request->descricao,
        'conteudo' => $request->conteudo,
        'curso_id' => $request->curso,
        'redator_id' => $user->id,
        'orador_id' => $request->orador,
        'local' => $request->local,
        'data_hora' => $request->data." ".$request->hora,
        'created_at' => $currentDateString,
        'updated_at' => $currentDateString
        ];

        DB::table('atas')->insert($dadosATA);
        $ata_id = DB::getPdo()->lastInsertId();

        DB::commit(); //validar as transações
        return redirect()->route('edit-ata', ['id' => $ata_id])->with('success', 'ATA criada com sucesso!');
      }catch(\Exception $e){
          DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
        return back()->with('msg', $e);
      }
  }

  public function edit($id)
  {
    if(Gate::denies('read-ata')) abort(403, 'Unauthorized');

    $dadosATA = $this->getDadosATA($id);
    $ata = $dadosATA->ata;
    $curso = Curso::find($ata->curso_id);
    $orador = Militar::find($ata->orador_id);

    return view('forms.edit-ata', compact('ata', 'curso', 'orador'));
  }
  private function getDadosATA($id){
    $dadosATA = new \stdClass();
    $dadosATA->ata = Ata::find($id);
    return $dadosATA;
  }

  public function update(Request $request, $id)
  {
    if(Gate::denies('edit-ata')) abort(403, 'Unauthorized');

    try{
          DB::beginTransaction();
          $ata = Ata::find($id);

          $ata->descricao = $request->descricao;           
          $ata->conteudo = $request->conteudo;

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

  public function getPDF($id)
  {
    $dadosAta = $this->getDadosATA($id);
    
    $ata = $dadosAta->ata;

    $curso = Curso::find($ata->curso_id);
    $orador = Militar::find($ata->orador_id);
    $redator = User::find($ata->redator_id);

    list($date, $time) = explode(' ', $ata->data_hora);
    $dataPadrao = $this->getHourPadrao($date);

    $conteudoWithBreaks = nl2br(e($ata->conteudo));
    $paragraphs = explode('<br />', $conteudoWithBreaks);
    $conteudo = '';
    foreach ($paragraphs as $paragraph) {
      $conteudo .= '<p style="text-indent: 1em;">' . $paragraph . '</p>';
    }

    $pdf = \PDF::loadView('pdf.ata', compact('ata', 'orador', 'redator', 'curso', 'dataPadrao', 'time', 'conteudo'));

    return $pdf->stream();
  }
}