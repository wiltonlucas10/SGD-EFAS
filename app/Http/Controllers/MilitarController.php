<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\User;
use App\Militar;
use App\DadosMilitar;
use App\Role;
use App\RoleUser;
use App\Pgrad;
use App\Pelotao;
use App\Curso;
use App\Escolaridade;
use App\EstadoCivil;
use App\Cidade;
use App\Estado;

class MilitarController extends Controller
{
  private function checkPermission()
  {
    if (Gate::denies('user-manager'))
      abort(403, 'Unauthorized');
  }

  public function isDisponivelNPM(Request $request)
  {
    $isDisponivel = User::where('nro_policia', $request->nro_policia)->first();
    if (is_null($isDisponivel)) {
      return response()->json('{"data": true}', 200);
    } else {
      return response()->json('{"data": false}', 200);
    }
  }

  public function index(Request $request)
  {
    if (Gate::denies('read-discentes'))
      abort(403, 'Unauthorized');

    $curso = Auth::user()->militar->curso_id;
    $pelotao_id = $request->pelotao_id;
    $nro_policia = $request->nro_policia;
    $nome = $request->nome;

    $militares = Militar::selectRaw('militars.id, militars.pgrad_id, militars.pelotao_id, militars.user_id, militars.nome_completo')
      ->join('users', 'users.id', '=', 'militars.user_id')
      ->join('role_user', 'users.id', '=', 'role_user.user_id')
      ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
      ->join('cursos', 'pelotaos.curso_id', '=', 'cursos.id')
      ->where('pelotaos.curso_id', 'like', is_null($curso) ? '%' : $curso)
      ->where('pelotaos.id', 'like', (empty($pelotao_id) ? '%' : $pelotao_id))
      ->where('users.nro_policia', 'like', (empty($nro_policia) ? '%' : $nro_policia))
      ->where('cursos.id', 'like', (empty($curso) ? '%' : $curso));

    $militares = $militares->where(function ($query) use ($nome) {
      $query->orWhere('militars.nome_completo', 'LIKE', '%' . $nome . '%');
      $query->orWhere('users.nome', 'LIKE', '%' . $nome . '%');
    })

      ->distinct()->paginate(30); //todos os militares do curso informado

    return view('militar.index', compact('militares', 'curso', 'pelotao_id', 'nro_policia', 'nome'));

  }

  public function new(Request $request)
  {
    if (Gate::denies('create-user'))
      abort(403, 'Unauthorized');

    //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
    $rota = 'new-militar';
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

    $militar = new Militar();
    $militar->user = new User();
    $militar->pgrad = new Pgrad();
    $militar->pelotao = new Pelotao();
    $militar->curso = new Curso();

    if (Gate::denies('user-manager')) {

      $roles = Role::where('label', 'Discente CFSd')->get();
      $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')->where('curso_id', 'like', ($curso == null) ? '%' : $curso)->get();
      $pgrads = Pgrad::orderBy('id', 'DESC')->where('graduacao', 'not like', '%sem%')->where('graduacao', '<>', '')->get();
    } else {
      $roles = Role::all();
      $pelotoes = Pelotao::where('curso_id', 'like', ($curso == null) ? '%' : $curso)->get();
      $pgrads = Pgrad::all();
    }


    return view('militar/form', compact('militar', 'roles', 'pgrads', 'pelotoes', 'curso'));
  }




  public function view($id)
  {
    if (Gate::denies('create-user'))
      abort(403, 'Unauthorized');
    $militar = Militar::find($id);
    return view('militar.view', compact('militar'));
  }

  public function store(Request $request)
  {
    if (Gate::denies('create-user'))
      abort(403, 'Unauthorized');
    $request->validate([
      'nome' => 'required',
      'nro_policia' => 'required|unique:users|numeric',
      'nome_completo' => 'required',
      'pgrad_id' => 'required',
      'pelotao_id' => 'required',
      'sexo' => 'required'
    ]);

    $user = new User([
      'nome' => $request->get('nome'),
      'nro_policia' => $request->get('nro_policia'),
      'password' => Hash::make($request->get('nro_policia'))
    ]);
    $user->save();

    $militar = new Militar();
    $militar->user_id = $user->id;
    $militar->nome_completo = $request->get('nome_completo');
    $militar->pgrad_id = $request->get('pgrad_id');
    $militar->pelotao_id = $request->get('pelotao_id');
    $militar->curso_id = $request->get('curso_id');
    $militar->sexo = $request->get('sexo');
    $militar->save();

    $dadosMilitar = new DadosMilitar();
    $dadosMilitar->militar_id = $militar->id;
    $dadosMilitar->save();

    $roles = $request->get('roles');

    if (is_array($roles)) {
      foreach ($roles as $role_id) {
        if (RoleUser::where('user_id', $user->id)->where('role_id', $role_id)->get()->count() > 0) {
          echo "ok";
        } else {
          $roleUser = new RoleUser([
            'user_id' => $user->id,
            'role_id' => $role_id
          ]);
          $roleUser->save();
        }
      }
    }

    return redirect()->back()->with('success', 'Militar adicionado com sucesso!');
    // return redirect('/user')->with('success', 'Militar adicionado com sucesso!');
  }

  public function update(Request $request)
  {
    $militar = Militar::find($request->militar_id);
    $militar->nome_completo = $request->get('nome_completo');
    $militar->pgrad_id = $request->get('pgrad_id');
    $militar->pelotao_id = $request->get('pelotao_id');
    $militar->curso_id = $request->get('curso_id');
    $militar->sexo = $request->get('sexo');
    $militar->save();

    $user = $militar->user;
    $user->nome = $request->nome;
    $user->nro_policia = $request->nro_policia;
    $user->save();

    $dm = $militar->dados;
    $dm->nome_pai = $request->nome_pai;
    $dm->nome_mae = $request->nome_mae;
    $dm->estado_civil_id = $request->estado_civil_id;
    $dm->nome_conjuge = $request->nome_conjuge;
    $dm->data_nascimento = $request->data_nascimento;
    $dm->opm_origem = $request->opm_origem;

    $dm->cpf = $request->cpf;
    $dm->rg = $request->rg;
    $dm->escolaridade_id = $request->escolaridade_id;
    $dm->formacao_academica = $request->formacao_academica;
    $dm->naturalidade = $request->naturalidade;

    $dm->endereco_atual = $request->endereco_atual;
    $dm->bairro_atual = $request->bairro_atual;
    $dm->cidade_atual_id = $request->cidade_atual_id;
    $dm->complemento_atual = $request->complemento_atual;
    //o que foi modificado 
    $dm->endereco_origem = $request->endereco_origem;
    $dm->bairro_origem = $request->bairro_origem;
    $dm->cidade_origem_id = $request->cidade_origem_id;
    $dm->complemento_origem = $request->complemento_origem;
    //-----------------------------------------------------

    $dm->habilidades = $request->habilidades;
    $dm->categoria_cnh = $request->categoria_cnh;
    $dm->categoria_credenciamento = $request->categoria_credenciamento;

    $dm->telefone1 = $request->telefone1;
    $dm->tipo_telefone1 = $request->tipo_telefone1;
    $dm->telefone2 = $request->telefone2;
    $dm->tipo_telefone2 = $request->tipo_telefone2;
    $dm->telefone3 = $request->telefone3;
    $dm->tipo_telefone3 = $request->tipo_telefone3;
    $dm->funcao_pm = $request->funcao_pm;

    $dm->marca_veiculo1 = $request->marca_veiculo1;
    $dm->modelo_veiculo1 = $request->modelo_veiculo1;
    $dm->cor_veiculo1 = $request->cor_veiculo1;
    $dm->placa_veiculo1 = $request->placa_veiculo1;

    $dm->marca_veiculo2 = $request->marca_veiculo2;
    $dm->modelo_veiculo2 = $request->modelo_veiculo2;
    $dm->cor_veiculo2 = $request->cor_veiculo2;
    $dm->placa_veiculo2 = $request->placa_veiculo2;

    $dm->marca_armamento1 = $request->marca_armamento1;
    $dm->modelo_armamento1 = $request->modelo_armamento1;
    $dm->serial_armamento1 = $request->serial_armamento1;
    $dm->craf_armamento1 = $request->craf_armamento1;

    $dm->marca_armamento2 = $request->marca_armamento2;
    $dm->modelo_armamento2 = $request->modelo_armamento2;
    $dm->serial_armamento2 = $request->serial_armamento2;
    $dm->craf_armamento2 = $request->craf_armamento2;

    $dm->save();

    return redirect()->back()->with('success', 'Dados atualizados com sucesso!');
  }

    public function editar($id)
    {
        $user = Auth::user();
        $militar = Militar::find($id);
        if (is_null($militar->curso_id)) {
        $pelotoes = Pelotao::all();
        } else {
        $pelotoes = Pelotao::where('curso_id', $militar->curso_id)->get();
        }
        $pgrads = Pgrad::all();
        $estadosCivis = EstadoCivil::all();
        $escolaridades = Escolaridade::all();
        $cursos = Curso::all();
        $estados = Estado::all();
        // if ($militar->dados != null && $militar->dados->cidade != null) {
        //   $cidades = Cidade::where('estado_id', $militar->dados->cidade->estado->id)->get();
        // } else {
        //   $cidades = [];
        // }

        // Cidades do endereço atual
        if ($militar->dados != null && $militar->dados->cidade != null) {
            $cidades_atual = Cidade::where(
                'estado_id', 
                $militar->dados->cidade->estado->id
            )->get();
        } else {
            $cidades_atual = collect();
        }

        $cidades_origem = $militar->dados && $militar->dados->cidadeOrigem
        ? Cidade::where(
                'estado_id', 
                $militar->dados->cidadeOrigem->estado->id
            )->get()
        : collect();

        return view(
            'militar.editar', 
            compact(
                'militar', 
                'cursos', 
                'cidades_atual', 
                'cidades_origem', 
                'estados', 
                'escolaridades', 
                'estadosCivis', 
                'militar', 
                'pelotoes', 
                'pgrads'
            )
        );
    }

  public function buscarByNPM(Request $request)
  {
    $search = $request['nro_policia'];
    $user = User::where('nro_policia', $search)->with('militar')->first();
    if ($user == null || $user->militar == null)
      return response()->json(null, 404);
    $user->militar->pgrad->sigla;
    $user->url_foto = $user->militar->getUrlFoto();
    return response()->json($user);
  }


  public function buscarONPM(Request $request)
  {
    try {
      $search = $request['text'];
      $militares = Militar::selectRaw('militars.id, militars.user_id, militars.pgrad_id, militars.pelotao_id, militars.nome_completo')
        ->join('users', 'users.id', '=', 'militars.user_id')
        ->where('users.nome', 'LIKE', '%' . $search . '%')->with('user')->with('pgrad')->orderBy('users.nome')->limit(6)->get();
      foreach ($militares as $m) {
        $m->url_foto = $m->getUrlFoto();
      }
      return response()->json($militares);
    } catch (\Exception $e) {
      return response()->json(null, 404);
    }

  }

  public function discentes(Request $request)
  {
    if (Gate::denies('read-discentes'))
      abort(403, 'Unauthorized');

    $curso = $request->curso;
    $pelotao_id = $request->pelotao_id;
    $nro_policia = $request->nro_policia;
    $nome = $request->nome;

    $militares = Militar::selectRaw('
        militars.id, 
        militars.pgrad_id, 
        militars.pelotao_id, 
        militars.user_id, 
        militars.nome_completo
    ')
        ->join('users', 'users.id', '=', 'militars.user_id')
        ->join('role_user', 'users.id', '=', 'role_user.user_id')
        ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
        ->join('cursos', 'pelotaos.curso_id', '=', 'cursos.id')
        // ->where('role_user.role_id', 1)
        ->where('pelotaos.titulo', 'like', '%PELOT%')
        ->where('pelotaos.id', 'like', (empty($pelotao_id) ? '%' : $pelotao_id))
        ->where('users.nro_policia', 'like', (empty($nro_policia) ? '%' : $nro_policia))
        ->where('cursos.id', 'like', (empty($curso) ? '%' : $curso));

    // $searchWords = explode(' ',$nome);
    // $militares = $militares->where(function($query) use($searchWords){
    //   foreach($searchWords as $word){
    //       $query->orWhere('militars.nome_completo', 'LIKE', '%'.$word.'%');
    //   }
    // })
    $militares = $militares->where(function ($query) use ($nome) {
      $query->orWhere('militars.nome_completo', 'LIKE', '%' . $nome . '%');
      $query->orWhere('users.nome', 'LIKE', '%' . $nome . '%');
    })
      ->distinct()->paginate(10); //busca todos os discentes do curso informado

    return view('militar.index', compact('militares', 'curso', 'pelotao_id', 'nro_policia', 'nome'));
  }

  public function discentes_efsd() //deprecated
  {
    if (Gate::denies('read-discentes'))
      abort(403, 'Unauthorized');
    $militares = Militar::selectRaw('militars.id, militars.pgrad_id, militars.pelotao_id, militars.user_id, militars.nome_completo')
      ->join('users', 'users.id', '=', 'militars.user_id')
      ->join('role_user', 'users.id', '=', 'role_user.user_id')
      ->where('role_user.role_id', 1)
      ->get();

    return view('militar.index', compact('militares'));
  }

  public function uploadFoto(Request $request)
  {
    // $this->validate($request, [
    //     'foto' => 'mimes:jpg |max:4096',
    // ],
    // $messages = [
    //     'required' => 'The :attribute field is required.',
    //     'mimes' => 'Somente imagens .jpg são permitidas.'
    // ]);

    $name = $request->nro_policia;

    if ($request->hasFile('foto')) {
      $file = $request->file('foto');
      if ($file->isValid()) {

        $newFilename = 'public/avatar/' . $name . '.jpg'; //$file->getClientOriginalExtension()

        $path = Storage::put('public/avatar/', $file);

        if (Storage::disk('local')->exists($newFilename)) {
          Storage::delete($newFilename);
        }

        Storage::move($path, $newFilename);

        if (Storage::disk('local')->exists($newFilename)) {
          return response($this->getUrlFoto($name), 200);
        } else {
          return response('Erro ao processar requisição', 500);
        }
      }
    } else {
      return response('Arquivo não encontrado', 404);
    }
  }

  public function getUrlFoto($nro_policia)
  {
    if (Storage::disk('local')->exists('public/avatar/' . $nro_policia . '.jpg')) {
      return Storage::disk('local')->url('public/avatar/' . $nro_policia . '.jpg');
    } else {
      return 'img/default-user-image.png';
    }
  }

  public function buscaHabilidades(Request $request)
  {
    $search = empty($request->search) ? '' : $request->search;

    $result = \App\DadosMilitar::
      where('habilidades', 'like', empty($request->search) ? '' : '%' . $request->search . '%')
      ->orWhere('formacao_academica', 'like', empty($request->search) ? '' : '%' . $request->search . '%')
      ->get();
    return view('busca-moita', compact('search', 'result'));
  }

  public function loginMilitar($militar_id)
  {
    if (Gate::denies('super-user'))
      abort(403, 'Unauthorized');
    $militar = Militar::find($militar_id);
    Auth::login($militar->user);
    return redirect()->back();
  }
}
