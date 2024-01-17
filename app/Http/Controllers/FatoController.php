<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\User;
use App\Militar;
use App\Fato;
use App\StatusFato;
use App\Pelotao;
use App\TipoFato;
use App\Pgrad;
use App\ResponsavelPelotao;
use App\DecisaoFato;
use App\Mensagem;
use App\HistoricoFato;
use App\Curso;

class FatoController extends Controller
{

  public function __construct()
  {
      set_time_limit(8000000);
  }
      public function index(Request $request)
      {

          $user = Auth::user();
          $search = $request->search;
          $search_pelotao_id = $request->search_pelotao_id;
          $search_tipo_fato_id = $request->search_tipo_fato_id;
          $search_status_fato_id = $request->search_status_fato_id;
          $search_comunicado = $request->search_comunicado;
          $search_comunicante = $request->search_comunicante;
          $search_data = $request->search_data;
          $search_curso = $user->militar->curso_id;

          $pages = 15;
          if(Gate::denies('fato-manager')){ // testa se tem permissão de gerenciar os fatos
            $fatos = Fato::where('comunicante_id', $user->militar->id)->orderBy('data_hora', 'desc')->paginate($pages); //se não tem, mostra somente os fatos gerados por ele.
            if(!empty($search)) {
                $fatos = Fato::selectRaw('fatos.id, fatos.comunicante_id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.status_fato_id, fatos.data_hora')
                ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
                ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
                ->join('militars as mi', 'fatos.comunicante_id', '=', 'mi.id')
                ->join('users as comunicante', 'comunicante.id', '=', 'mi.user_id')
                ->join('users as comunicado', 'comunicado.id', '=', 'militars.user_id')
                ->where('pelotaos.id', 'like', empty($search_pelotao_id)?'%':$search_pelotao_id)
                ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%':$search_tipo_fato_id)
                ->where('fatos.status_fato_id', 'like', empty($search_status_fato_id)?'%':$search_status_fato_id)
                ->where('comunicante.nome', 'like', empty($search_comunicante)?'%':'%'.$search_comunicante.'%')
                ->where('comunicado.nome', 'like', empty($search_comunicado)?'%':'%'.$search_comunicado.'%')
                ->where('comunicante_id', $user->militar->id)
                ->orderBy('data_hora', 'desc')
                ->paginate($pages);
            }
          }else{
            $fatos = Fato::orderBy('data_hora', 'desc')->paginate($pages); // se tiver mostra todos os fatos
            if(!empty($search)) {
                $fatos = Fato::selectRaw('fatos.id, fatos.comunicante_id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.status_fato_id, fatos.data_hora')
                ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
                ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
                ->join('militars as mi', 'fatos.comunicante_id', '=', 'mi.id')
                ->join('users as comunicante', 'comunicante.id', '=', 'mi.user_id')
                ->join('users as comunicado', 'comunicado.id', '=', 'militars.user_id')
                ->where('pelotaos.id', 'like', empty($search_pelotao_id)?'%':$search_pelotao_id)
                ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%':$search_tipo_fato_id)
                ->where('fatos.status_fato_id', 'like', empty($search_status_fato_id)?'%':$search_status_fato_id)
                ->where('comunicante.nome', 'like', empty($search_comunicante)?'%':'%'.$search_comunicante.'%')
                ->where('comunicado.nome', 'like', empty($search_comunicado)?'%':'%'.$search_comunicado.'%')
                ->where('militars.curso_id', 'like', empty($search_curso)?'%':$search_curso)
                // ->where('DATE_FORMAT(fatos.data_hora, "%Y-%m-%d") ', 'like', empty($search_data)?'%':$search_data)
                ->orderBy('data_hora', 'desc')->paginate($pages);

                // if(!empty($search_pelotao_id)){
                //   $fatos = $fatos->where('pelotaos.id', $search_pelotao_id);
                // }
                // $fatos = $fatos->where('militars.nome_completo', 'LIKE', '%'.$search.'%');
                // $fatos = $fatos->where('comunicante.nome', 'LIKE', '%'.$search.'%');

            }
          }

          $tipos_fato = TipoFato::all();
          $status_fatos= StatusFato::all();
          $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->where('curso_id', 'like', ($user->militar==null || $user->militar->curso_id==null)?'%':$user->militar->curso_id)->get();

          return view('cfa.index', compact('fatos', 'search', 'tipos_fato', 'status_fatos', 'pelotoes', 'search_data',
           'search_pelotao_id', 'search_tipo_fato_id', 'search_status_fato_id', 'search_comunicado', 'search_comunicante'));
      }

      public function validar(Request $request)
      {
          $user = Auth::user();
          $decisoes = DecisaoFato::all();

          $search_pelotao_id = $request->search_pelotao_id;
          $search_militar = $request->search_militar;
          $search_tipo_fato_id = $request->search_tipo_fato_id;
          $regPages = 15;
          if(Gate::denies('fato-manager')){ // testa se tem permissão de gerenciar os fatos
            $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
            foreach ($queryPel as $p) {
              $pelotoes[] = $p->pelotao_id;// se não tem pega os pelotoes que é responsável
            }

            if(!isset($pelotoes)) $pelotoes = [];
            $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
            ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
            ->join('users', 'users.id', '=', 'militars.user_id')
            ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
            ->whereIn('pelotao_id', $pelotoes)
            ->where('militars.pelotao_id', 'like', empty($search_pelotao_id)?'%': $search_pelotao_id)
            ->where('users.nome', 'like', empty($search_militar)?'%': '%'.$search_militar.'%')
            ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%': '%'.$search_tipo_fato_id.'%')
            ->where('status_fato_id', 1)
            ->where('tipo_fato_id', '<', 4)
            ->paginate($regPages); // se tiver mostra todos os viagems

            $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->whereIn('id', $pelotoes)->get();
          }else{
            $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
            ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
            ->join('users', 'users.id', '=', 'militars.user_id')
            ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
            ->where('militars.pelotao_id', 'like', empty($search_pelotao_id)?'%': $search_pelotao_id)
            ->where('users.nome', 'like', empty($search_militar)?'%': '%'.$search_militar.'%')
            ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%': '%'.$search_tipo_fato_id.'%')
            ->where('status_fato_id', 1)
            ->where('tipo_fato_id', '<', 4)
            ->where('militars.curso_id', 'like', ($user->militar==null || $user->militar->curso_id==null)?'%':$user->militar->curso_id)
            ->paginate($regPages); // se tiver mostra todos os viagems
            $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->where('curso_id', 'like', ($user->militar==null || $user->militar->curso_id==null)?'%':$user->militar->curso_id)->get();
          }
          $decisoes = DecisaoFato::all();
          // exit();

          $route ='validar-fato';
          return view('cfa.validar-cfa', compact('fatos', 'decisoes', 'pelotoes', 'search_tipo_fato_id','search_pelotao_id', 'search_militar', 'route'));
      }

      public function validarTodosOsCAs(Request $request)
      {
          $user = Auth::user();
          $decisoes = DecisaoFato::all();

          $search_pelotao_id = $request->search_pelotao_id;
          $search_militar = $request->search_militar;
          $search_tipo_fato_id = $request->search_tipo_fato_id;
          $regPages = 15;

          $fatos = Fato::selectRaw('fatos.id, comunicado_id, tipo_fato_id, comunicante_id, fatos.data_hora ')
          ->join('militars as comunicado', 'fatos.comunicado_id', 'comunicado.id' )
          ->join('users', 'users.id', 'comunicado.user_id' )
          ->where('status_fato_id', 1)
          ->where('comunicado.pelotao_id', 'like', empty($search_pelotao_id)?'%': $search_pelotao_id)
          ->where('users.nome', 'like', empty($search_militar)?'%': '%'.$search_militar.'%')
          ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%': '%'.$search_tipo_fato_id.'%')
          ->where('tipo_fato_id', '<', 4)
          ->where('comunicado.curso_id','like', ($user->militar==null || $user->militar->curso_id==null)?'%':$user->militar->curso_id)
          ->paginate($regPages); // se tiver mostra todos os viagems

          $route ='validar-fato-cas';
          $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->where('curso_id', 'like', ($user->militar==null || $user->militar->curso_id==null)?'%':$user->militar->curso_id)->get();
          return view('cfa.validar-cfa', compact('fatos', 'decisoes', 'pelotoes', 'search_tipo_fato_id','search_pelotao_id', 'search_militar', 'route'));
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
              // $msg->save();
              break;
            case 2: //Arquivar c/ Registro
              $fato->status_fato_id = 2;
              // if($fato->tipo_fato == 1 || $fato->tipo_fato == 2){ //Se tipo de fato for positivo ou negativo envia msg
              //   $msg->save();
              // }
              break;
            case 3: //Arquivar s/ Registro
              $fato->status_fato_id = 3;
              break;
            case 5: //Comunicar
              $fato->status_fato_id = 9;
              break;
            default:
              $fato->status_fato_id = 1; //aguardando decisao
              break;
          }
          $fato->save();

          DB::commit(); //validar as transações

          return redirect()->back()->with('success', 'CFA despachado com sucesso!');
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

      public function create(Request $request)
      {
          if(Gate::denies('create-fato')){
            abort(403);
          }
          $rota = 'new-fato';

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

          if(Curso::where("titulo", "like", "%Interior%")->where("id", $curso)->first() != null && Gate::denies('super-user')){ //curso do interior
            $militares = User::selectRaw('militars.id, users.nro_policia, users.nome, pelotaos.titulo, c_a_s.titulo as \'ca\'')
            ->join('role_user', 'users.id', '=', 'role_user.user_id')
            ->join('militars', 'users.id', '=', 'militars.user_id')
            ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id')
            ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
            ->join('c_a_s', 'c_a_s.id', '=', 'pelotaos.c_a_id')
            ->where('role_user.role_id', 1)
            ->where('pelotaos.curso_id', '=', $curso)
            ->whereIn('pelotaos.id', $user->militar->getPelotoesIds())
            ->get();
          }else{
            $militares = User::selectRaw('militars.id, users.nro_policia, users.nome, pelotaos.titulo, c_a_s.titulo as \'ca\'')
            ->join('role_user', 'users.id', '=', 'role_user.user_id')
            ->join('militars', 'users.id', '=', 'militars.user_id')
            ->join('pgrads', 'pgrads.id', '=', 'militars.pgrad_id')
            ->join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')
            ->join('c_a_s', 'c_a_s.id', '=', 'pelotaos.c_a_id')
            ->where('role_user.role_id', 1)
            ->where('pelotaos.curso_id', '=', $curso)
            ->get();
          }


          $fato = new Fato();
          // $fato->tipo_fato = $tipo_fato3;
          $tipos_fato = TipoFato::all();
          // $tipos_fato = array($tipo_fato, $tipo_fato2, $tipo_fato3);
          return view('cfa/form-create', compact('fato', 'tipos_fato', 'militares', 'curso'));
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
                 if(Fato::where('comunicado_id', $id)->where('descricao', $request->descricao)->where('data_hora', $request->data." ".$request->hora)->first() == null){
                   DB::table('fatos')->insert($dados);
                 }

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
          $status_fatos = StatusFato::all();
          return view('cfa/form-editar', compact('fato', 'tipos_fato', 'status_fatos'));
      }

      public function update(Request $request, $id)
      {
          $fato = Fato::find($id);
          if($fato->status_fato_id != 1 && Gate::denies('editar-cfa-despachada')){ // verifica se a CFA foi despachada e se tem permissão para editar.
            abort(401);
          }
          $changes = [];


          if($fato->tipo_fato_id != $request->tipo_fato){
            $h = new HistoricoFato();
            $h->antigo = $fato->tipo_fato_id;
            $h->novo = $request->tipo_fato;
            $h->justificativa = $request->justificativa;
            $h->campo = 'tipo_fato_id';

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->tipo_fato_id = $request->tipo_fato;
          }
          if($fato->data_hora != $request->data." ".$request->hora.":00"){
            $h = new HistoricoFato();
            $h->antigo = $fato->data_hora;
            $h->novo = $request->data." ".$request->hora;
            $h->campo = 'data_hora';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->data_hora = $request->data." ".$request->hora;
          }
          if($fato->local != $request->local){
            $h = new HistoricoFato();
            $h->antigo = $fato->local;
            $h->novo = $request->local;
            $h->campo = 'local';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->local = $request->local;
          }
          if($fato->descricao != $request->descricao){
            $h = new HistoricoFato();
            $h->antigo = $fato->descricao;
            $h->novo = $request->descricao;
            $h->campo = 'descricao';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->descricao = $request->descricao;
          }
          if($fato->interpelacao_comunicante != $request->intepelacao){
            $h = new HistoricoFato();
            $h->antigo = $fato->interpelacao_comunicante;
            $h->novo = $request->intepelacao;
            $h->campo = 'interpelacao_comunicante';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->interpelacao_comunicante = $request->intepelacao;
          }
          if($fato->pergunta_comunicante !=  $request->pergunta_comunicante){
            $h = new HistoricoFato();
            $h->antigo = $fato->pergunta_comunicante;
            $h->novo = $request->pergunta_comunicante;
            $h->campo = 'pergunta_comunicante';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->pergunta_comunicante =  $request->pergunta_comunicante;
          }
          if($fato->resposta_comunicante != $request->resposta_comunicante){
            $h = new HistoricoFato();
            $h->antigo = $fato->resposta_comunicante;
            $h->novo = $request->resposta_comunicante;
            $h->campo = 'resposta_comunicante';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->resposta_comunicante = $request->resposta_comunicante;
          }
          if($fato->observacoes != $request->observacoes){
            $h = new HistoricoFato();
            $h->antigo = $fato->observacoes;
            $h->novo = $request->observacoes;
            $h->campo = 'observacoes';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->observacoes = $request->observacoes;
          }
          if($fato->status_fato_id != $request->status_fato_id && !empty($request->status_fato_id)){
            $h = new HistoricoFato();
            $h->antigo = $fato->status_fato_id;
            $h->novo = $request->status_fato_id;
            $h->campo = 'status_fato_id';
            $h->justificativa = $request->justificativa;

            $h->user_id = Auth::user()->id;
            $h->fato_id = $fato->id;
            $h->save();
            $fato->status_fato_id = $request->status_fato_id ;
          }
          $fato->save();
          return redirect()->route('view-fato', [$id]) ;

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
          $historico = HistoricoFato::where('fato_id', $fato->id)->get();
          return view('cfa/view', compact('fato', 'historico'));
      }

      public function destroy($id)
      {
        Fato::find($id)->delete();
        return redirect()->back()->with('success', 'Fato removido com sucesso!');
      }


      public function avaliarFatosGDE(Request $request)
      {
        $user = Auth::user();
        $decisoes = DecisaoFato::all();

        $search_pelotao_id = $request->search_pelotao_id;
        $search_militar = $request->search_militar;
        $search_tipo_fato_id = $request->search_tipo_fato_id;
        $regPages = 15;

        if(Gate::denies('fato-manager')){ // testa se tem permissão de gerenciar os fatos
          $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
          foreach ($queryPel as $p) {
            $pelotoes[] = $p->pelotao_id;// se não tem pega os pelotoes que é responsável
          }

          if(!isset($pelotoes)) $pelotoes = [];
          $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
          ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
          ->join('users', 'users.id', '=', 'militars.user_id')
          ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
          ->whereIn('pelotao_id', $pelotoes)
          ->where('militars.pelotao_id', 'like', empty($search_pelotao_id)?'%': $search_pelotao_id)
          ->where('users.nome', 'like', empty($search_militar)?'%': '%'.$search_militar.'%')
          ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%': '%'.$search_tipo_fato_id.'%')
          ->where('status_fato_id', 1)
          ->where('tipo_fato_id', '>', 3)
          ->paginate($regPages); // se tiver mostra todos os viagems

          $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->whereIn('id', $pelotoes)->get();
        }else{
          $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
          ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
          ->join('users', 'users.id', '=', 'militars.user_id')
          ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
          ->where('militars.pelotao_id', 'like', empty($search_pelotao_id)?'%': $search_pelotao_id)
          ->where('users.nome', 'like', empty($search_militar)?'%': '%'.$search_militar.'%')
          ->where('fatos.tipo_fato_id', 'like', empty($search_tipo_fato_id)?'%': '%'.$search_tipo_fato_id.'%')
          ->where('status_fato_id', 1)
          ->where('tipo_fato_id', '>', 3)
          ->paginate($regPages); // se tiver mostra todos os viagems
          $pelotoes = Pelotao::where('titulo', 'like', '%turma%')->get();
        }
        $decisoes = DecisaoFato::all();
        // exit();

        $route ='avaliar-fatos-gde';
        return view('cfa.validar-fatos-gde', compact('fatos', 'decisoes', 'pelotoes', 'search_tipo_fato_id','search_pelotao_id', 'search_militar', 'route'));

      }

      public function aprovarFatoGDE(Request $request)
      {
        $fato = Fato::find($request->fato_id);
        $fato->status_fato_id =  2; // arquivado com registro
        $fato->save();
        return redirect()->back()->with('success', 'Fato '.$fato->id.' aprovado com sucesso!');
      }

      public function reprovarFatoGDE(Request $request)
      {
        $fato = Fato::find($request->fato_id);
        $fato->status_fato_id =  3; // arquivado sem registro
        $fato->save();
        return redirect()->back()->with('danger', 'Fato '.$fato->id.' reprovado com sucesso!');
      }
}
