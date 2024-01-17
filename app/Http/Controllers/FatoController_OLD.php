<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\User;
use App\Militar;
use App\Fato;
use App\TipoFato;
use App\Pgrad;
use App\ResponsavelPelotao;
use App\DecisaoFato;
use App\Mensagem;

class FatoController extends Controller
{

  public function __construct()
  {
      set_time_limit(8000000);
  }
      public function index()
      {
          $user = Auth::user();
          if(Gate::denies('fato-manager')){ // testa se tem permissão de gerenciar os fatos
            $fatos = Fato::where('comunicante_id', $user->militar->id)->orderBy('data_hora', 'desc')->paginate(15); //se não tem, mostra somente os fatos gerados por ele.
          }else{
            $fatos = Fato::orderBy('data_hora', 'desc')->paginate(15); // se tiver mostra todos os fatos
          }

          return view('cfa', compact('fatos'));
      }

      public function validar()
      {
          $user = Auth::user();
          if(Gate::denies('fato-manager')){ // testa se tem permissão de gerenciar os fatos
            $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
            foreach ($queryPel as $p) {
              $pelotoes[] = $p->pelotao_id;// se não tem pega os pelotoes que é responsável
            }

            if(!isset($pelotoes)) $pelotoes = [];
            $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
            ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
            ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
            ->whereIn('pelotao_id', $pelotoes)
            ->where('status_fato_id', 1)
            ->get();

          }else{
            $fatos = Fato::where('status_fato_id', 1)->get(); // se tiver mostra todos os fatos
          }
          $decisoes = DecisaoFato::all();
          // exit();
          return view('cfa.validar-cfa', compact('fatos', 'decisoes', 'pelotoes'));
      }

      public function validarSave(Request $request)
      {

        try{

          DB::beginTransaction(); //marcador para iniciar transações
          $user = Auth::user();
          $msg = new Mensagem();
          $fato = Fato::find($request['fato_id']);
          $fato->decisao_fato_id = $request['decisao_id'];
          $fato->despachante_id = $user->militar->id;
          $fato->data_despacho = date("Y/m/d H:i");
          //dados msg
          $link = route('view-fato', ['id' => $fato->id]);
          $msg->assunto = "Novo Fato Acadêmico";
          $msg->remetente_id = $fato->comunicante_id;
          $msg->destinatario_id = $fato->comunicado_id;
          $msg->texto = "Você tem um novo fato acadêmico registrado, <a href=".$link.">click aqui</a> para ver mais.";
          switch ($request['decisao_id']) {
            case 1: //ACAC/ACC
              $fato->status_fato_id = 6; //Fato será escalado para Atividade de Adequação de Comportamento.
              $msg->save();
              break;
            case 2: //Arquivar c/ Registro
              $fato->status_fato_id = 2;
              $msg->save();
              break;
            case 3: //Arquivar s/ Registro
              $fato->status_fato_id = 3;
              break;
            case 4: //Comunicar
              //TODO: implementar
              $fato->status_fato_id = 9;
              break;
            default:
              $fato->status_fato_id = 1; //aguardando decisao
              break;
          }
          $fato->save();

          DB::commit(); //validar as transações

          return redirect('/fato/validar')->with('success', 'CFA despachado com sucesso!');
        }catch(\Exception $e){
           DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
          return back()->with('msg', $e);
        }
      }

      public function Json(Request $request)
      {
        $fato = Fato::find($request['id']);
        // return($request['id']);
        return response()->json($fato);
      }

      public function create()
      {
          if(Gate::denies('create-fato')){
            abort(403);
          }
          $tipo_fato = new TipoFato();
          $tipo_fato->id = 1;
          $tipo_fato->label = 'Positivo';
          $tipo_fato2 = new TipoFato();
          $tipo_fato2->id = 2;
          $tipo_fato2->label = 'Negativo';
          $tipo_fato3 = new TipoFato();
          $tipo_fato3->id = 3;
          $tipo_fato3->label = 'Neutro';

          $militares = User::selectRaw('militars.id, users.nro_policia, users.nome, pelotaos.titulo')
          ->join('role_user', 'users.id', '=', 'role_user.user_id')
          ->join('militars', 'users.id', '=', 'militars.user_id')
          ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id')
          ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
          ->where('role_user.role_id', 1)
          ->get();


          $fato = new Fato();
          $fato->tipo_fato = $tipo_fato3;
          // $tipos_fato = TipoFato::all();
          $tipos_fato = array($tipo_fato, $tipo_fato2, $tipo_fato3);
          return view('forms/create-fato', compact('fato', 'tipos_fato', 'militares'));
      }

      public function store(Request $request){

        try{
            $user = Auth::user();
            if($user->id == 1){
              echo "O Root não pode cadastrar CFA, pois não tem número de Polícia.";
              exit();
            }
            $testemunha_id = $request->testemunha_id!=''?$request->testemunha_id:null;
             DB::beginTransaction(); //marcador para iniciar transações

               foreach ($request->comunicados as $id) {

                 // $fato = new Fato();
                 // $fato->comunicado_id = $id;
                 // $fato->tipo_fato_id = $request->tipo_fato;
                 // $fato->comunicante_id = $user->militar->id;
                 // $fato->testemunha_id = $testemunha_id;
                 // $fato->data_hora = $request->data." ".$request->hora;
                 // $fato->local = $request->local;
                 // $fato->descricao = $request->descricao;
                 // $fato->interpelacao_comunicante =  $request->intepelacao;
                 // $fato->pergunta_comunicante =  $request->interpelacao_pergunta;
                 // $fato->resposta_comunicante = $request->interpelacao_resposta;
                 // $fato->observacoes = $request->observacoes;

                 $dados = [
                   'id' => null,
                   'comunicado_id' => $id,
                   'tipo_fato_id' => $request->tipo_fato,
                   'comunicante_id' =>$user->militar->id,
                   'testemunha_id' => $testemunha_id,
                   'data_hora' => $request->data." ".$request->hora,
                   'local' => $request->local,
                   'descricao' => $request->descricao,
                   'interpelacao_comunicante' =>  $request->intepelacao,
                   'pergunta_comunicante' =>  $request->interpelacao_pergunta,
                   'resposta_comunicante' => $request->interpelacao_resposta,
                   'observacoes' =>  $request->observacoes
                 ];
                 DB::table('fatos')->insert($dados);
               }
             DB::commit(); //validar as transações
             return redirect('/fato')->with('success', 'CFA adicionada com sucesso!');
          }catch(\Exception $e){
             DB::rollback(); //reverter tudo, caso tenha acontecido algum erro.
            return back()->with('msg', $e);
          }
      }

      public function edit($id)
      {

          $fato = Fato::find($id);
          if($fato == null){
            abort(404);
          }
          $tipos_fato = TipoFato::all();
          if($fato->comunicante == null){
            $fato->comunicante = new Militar();
          }
          // echo ($fato->comunicante);
          // exit();

          return view('forms/edit-fato', compact('fato', 'tipos_fato'));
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
          if($fato == null){
            abort(404);
          }

          return view('view/fato', compact('fato'));
      }
}
