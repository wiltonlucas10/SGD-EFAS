<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\Ata;
use App\Militar;
use App\Mensagem;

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

      $militares = Militar::selectRaw('militars.user_id, militars.pgrad_id, militars.pelotao_id, (SELECT count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->leftjoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('status_fato_id', 6)
      ->where('tipo_fato_id', 2)
      ->where('pgrad_id', 18)
      ->where('pelotaos.curso_id', '=', $curso)
      ->where('matricula_aacs.id', null)
      ->groupBy('user_id')
      ->withTrashed()
      ->get();

      return view('forms.create-ata', compact('militares', 'curso'));
    }

    public function store(Request $request)
    {
      if(Gate::denies('create-ata')) abort(403, 'Unauthorized');
      try{
             $user = Auth::user();
             DB::beginTransaction(); //marcador para iniciar transações
             $dadosATA = [
             'id' => null,
             'data_hora' => $request->data." ".$request->hora,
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
        }catch(\Exception $e){
           DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
          return back()->with('msg', $e);
        }
    }

    private function getDadosAAC($id){
      $dadosAAC = new \stdClass();
      $dadosAAC->aac = Aac::find($id);
      $dadosAAC->militares = Militar::selectRaw('fatos.id as fato_id, militars.id as id, militars.user_id, militars.pgrad_id, militars.pelotao_id, (SELECT distinct count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->leftjoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('status_fato_id', 6)
      ->where('tipo_fato_id', 2)
      ->whereRaw('matricula_aacs.id is null') //SE Não foi matriculado ou se a matricula foi cancelada
      ->groupBy('user_id')
      ->get();


      $dadosAAC->militaresEscalados = Militar::selectRaw('fatos.id as fato_id, militars.nome_completo, militars.id as id, militars.user_id, militars.pgrad_id, militars.pelotao_id, matricula_aacs.id as matricula_id, matricula_aacs.funcao_pm as funcao_pm, (SELECT count(DISTINCT f.id) FROM fatos as f LEFT JOIN matricula_aacs as m ON(f.id = m.fato_id)  WHERE comunicado_id = militars.id AND f.tipo_fato_id = 2 AND f.status_fato_id = 6 AND m.id is null ) as qtd')
      ->join('fatos', 'fatos.comunicado_id', '=', 'militars.id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->join('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')
      ->where('matricula_aacs.aac_id', $id)
      ->where('matricula_aacs.deleted_at', null)
      ->groupBy('user_id')
      ->get();

      // print_r ($militaresEscalados);
      // exit();

      $id_escalados = [];
      foreach ($dadosAAC->aac->matriculas as $mat) {
        $id_escalados[] =  $mat->fato->comunicado_id;
      }
      $dadosAAC->id_escalados = $id_escalados;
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
      $pdf = \PDF::loadView('pdf.aac', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
      return $pdf->stream();
    }

    public function edit($id)
    {
      if(Gate::denies('read-aac')) abort(403, 'Unauthorized');
      $dadosAAC = $this->getDadosAAC($id);
      $aac = $dadosAAC->aac;
      $militares = $dadosAAC->militares;
      $id_escalados = $dadosAAC->id_escalados;
      $militaresEscalados = $dadosAAC->militaresEscalados;

      if($aac->status_acc_id == 1){ //se status for aberta
        return view('forms.edit-aac', compact('militares', 'aac', 'id_escalados', 'militaresEscalados'));
      }elseif($aac->status_acc_id == 4){ //se status for revisão
        $count = 1;
        return view('aac.revisao', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
      }elseif($aac->status_acc_id == 3){ //se status for cancelada
        $count = 1;
        return view('aac.cancelada', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
      }
      elseif($aac->status_acc_id == 2){ //retornar visão
        $count = 1;
        return view('aac.view', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
      }else {
          $pdf = \PDF::loadView('pdf.aac', compact('militares', 'aac', 'id_escalados', 'militaresEscalados', 'count'));
          return $pdf->stream();
      }
    }

    public function update(Request $request, $id)
    {

      if(Gate::denies('edit-aac')) abort(403, 'Unauthorized');
      try{
             // $user = Auth::user();
             DB::beginTransaction(); //marcador para iniciar transações

             $aac = Aac::find($id);
             $aac->data_hora = $request->data." ".$request->hora;
             $aac->descricao = $request->descricao;
             $aac->status_acc_id = 4;
             $aac->save();
             // print_r($aac->data_hora);

             // exit();
             //Rollback nos que não estão escalados
             foreach ($aac->matriculas as $mat) {  //Percorrer matriculas antigas para verificar se fato ainda está matriculado na acc
               if(!in_array($mat->fato_id, $request->escalados)){ //testa se não está matriculado, se não tiver o status do fato deverá voltar para 6 "devendo acc" e a matricula excluida;
                 $fato = $mat->fato;
                 $fato->status_fato_id = 6;
                 $fato->save();
                 $mat->forceDelete();
               }
             }

             //escala os novos
             foreach ($request->escalados as $escalar) { //Percorre a nova lista de escalados
               if(!$aac->matriculas->contains('fato_id', $escalar)){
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
           return redirect('/aac')->with('success', 'AAC atualizada com sucesso!');
        }catch(\Exception $e){
           DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
          return back()->with('msg', $e);
        }
    }

    public function abrirACC($id)
    {
      if(Gate::denies('edit-aac')) abort(403, 'Unauthorized');
      $aac = AAC::find($id);
      $aac->status_acc_id = 1;
      $aac->save();
      return redirect()->route('edit-aac', ['id' => $id])->with('success', 'AAC aberta com sucesso!');
    }

    public function fecharACC($id)
    {
      if(Gate::denies('edit-aac')) abort(403, 'Unauthorized');
      try{
         DB::beginTransaction();
         $user = Auth::user();
         $aac = AAC::find($id);
         $aac->status_acc_id = 2; //seta o status para fechada
         $aac->save();
         foreach ($aac->matriculas as $mat) {  //Percorrer matriculas antigas para verificar se fato ainda está matriculado na acc
           $link = route('view-fato', ['id' => $mat->fato->id]);
           $msg =  new Mensagem();
           $msg->assunto = "AAC - Atividade de Adequação de Comportamento";
           $msg->texto = "
           Você foi escalado para AAC - Atividade de Adequação de Comportamento, prevista para a data ".$aac->data_hora->format('d/m/Y H:i').".<br><br>

           Lista gerada pelo ".$user->militar->pgrad->sigla." PM ".$user->nome.', devido ao fato gerado no dia <a href="'.$link.'">'.$mat->fato->data_hora->format('d/m/Y H:i')."</a>
           ";
           $msg->destinatario_id = $mat->fato->comunicado_id;
           $msg->remetente_id = $user->militar->id;
           $msg->save();
         }
         // DB::rollback();
         DB::commit();
         return redirect()->route('edit-aac', ['id' => $id])->with('success', 'AAC fechada com sucesso!');

      }catch(\Exception $e){
        DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
       return back()->with('msg', $e);
      }
    }
}
