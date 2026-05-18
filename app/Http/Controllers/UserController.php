<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\User;
use App\Militar;
use App\Role;
use App\RoleUser;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private $user;

    public function __construct(User $user)
    {
      $this->user;
    }
    private function checkPermission()
    {
      if(Gate::denies('user-manager')) abort(403, 'Unauthorized');
    }

    public function importProfessoresFromCSV($value='')
    {
      if(Storage::exists('professores.csv')){
        $file_handle = fopen(storage_path('app/professores.csv'), 'r');
        while (!feof($file_handle)) {
            $row = fgetcsv($file_handle, 0, ',');
            if(is_array($row) && is_numeric($row[0])){

              try{
                $user = User::where('nro_policia', $row[0])->first();
                if($user != null) {
                  echo "O N° ".$row[0]." já está cadastrado no sistema.<br>";
                  if(is_null(RoleUser::where('user_id', '=', $user->id)->first()) ){

                    $roleUser = new RoleUser();
                    $roleUser->role_id = 1016; //Id Role professores
                    $roleUser->user_id = $user->id;
                    $roleUser->save();
                    echo "Permissão atribuida.";
                  }
                }elseif (!is_numeric($row[0])) {
                  echo "Linha inválida<br>";
                }else{
                  $user = new User();
                  $user->nro_policia = $row[0];
                  $user->password = Hash::make($user->nro_policia);
                  $user->nome = $row[1];
                  $user->save();

                  $militar = new Militar();
                  $militar->user_id = $user->id;
                  $militar->nome_completo = $row[2];
                  $militar->situacao = "Ativo";
                  $militar->pelotao_id = 1;
                  $militar->curso_id = 1;
                  $militar->pgrad_id = $row[3];
                  $militar->sexo = $row[4];
                  $militar->save();

                  $roleUser = new RoleUser();
                  $roleUser->role_id = 1016; //Id Role professores
                  $roleUser->user_id = $user->id;
                  $roleUser->save();

                  echo "O N° ".$row[0]." cadastrado com sucesso!<br>";
                }
              }catch(Exception $e){
                echo "Erro ao inserir o ".$row[0]." =>".$e;
              }
            }else{
              echo "Linha inválida<br>";
            }
        }
        fclose($file_handle);
      }else{
        echo "Nenhum arquivo encontrado!";
      }
    }

    //Importa Discentes de tabela CSV pé definida.
    public function formDiscentesFromCSV()
    {

      return view('import.militares');
    }
    //Importa Discentes de tabela CSV pé definida.
    public function importDiscentesFromCSV(Request $request)
    {
        $this->validate($request, [
            'csv' => 'required|max:4096',
        ],
        $messages = [
            'required' => 'The :attribute field is required.',
            'mimes' => 'Somente arquivos .csv são permitidos.'
        ]);

        $name = time();

        // return response()->json($request->csv);
        if ($request->hasFile('csv')) {
            $file = $request->file('csv');
            if ($file->isValid()) {

                $newFilename = './'. $name .'.'. $file->getClientOriginalExtension() ; //$file->getClientOriginalExtension()

                $path = Storage::put('./', $file);

                if(Storage::disk('local')->exists($newFilename)){
                  Storage::delete($newFilename);
                }

                Storage::move($path, $newFilename);

                if(Storage::disk('local')->exists($newFilename)){
                  return redirect()->route('import-ajax', ['filename' => $name.'.'. $file->getClientOriginalExtension(), 'role' => $request->role, 'curso' => $request->curso ]);
                }else{
                  return response('Erro ao processar requisição', 500);
                }
            }
        }else{
          return response('Arquivo não encontrado', 404);
        }
        // return response()->json($request);
    }

    public function index()
    {
      $this->checkPermission();
      // $users = User::paginate(10);
      $users = User::all();
      foreach ($users as $user) {
        if($user->militar == null){
          echo "Usuário não possui perfil militar vinculdo: " . $user->nro_policia;
        };
      }
      
      return view('users', compact('users'));
    }


    public function newUser()
    {
      $this->checkPermission();
      $user = new User();
      // $user->id = 0;
      $user->password = 'teste';
      $roles = Role::all();
      return view('forms/create-user', compact('user', 'roles'));
    }

    public function editUser($id)
    {
      $this->checkPermission();
      $user = User::where('id', '=', $id)->first();
      $roles = Role::all();
      return view('forms/edit-user', compact('user', 'roles'));
    }

    public function store(Request $request)
    {
      $this->checkPermission();
      $request->validate([
        'nome'=>'required',
        'nro_policia'=> 'required|string'
      ]);

      $user = new User([
      'nome' => $request->get('nome'),
      'nro_policia' => $request->get('nro_policia'),
      'password' => Hash::make($request->get('senha'))
      ]);
      $user->save();


      $roles = $request->get('roles');

      if(is_array($roles)){
        foreach ($roles as $role_id) {
          if( RoleUser::where('user_id', $user->id)->where('role_id', $role_id)->get()->count() > 0){
            echo "ok";
          }else{
            $roleUser = new RoleUser([
              'user_id' => $user->id,
              'role_id' => $role_id
            ]);
            $roleUser->save();
          }
        }
      }


      return redirect('/user')->with('success', 'Militar adicionado com sucesso!');
    }

    public function update(Request $request, $id)
    {
      $this->checkPermission();
      $request->validate([
        'nome'=>'required',
        'roles' => 'required'
      ]);

      $user = User::find($id);
      $user->nome = $request->get('nome');
      $user->save();

      $roles = $request->get('roles');

      foreach ($roles as $role_id) {
        if( RoleUser::where('user_id', $id)->where('role_id', $role_id)->get()->count() > 0){
          echo "ok";
        }else{
          $roleUser = new RoleUser([
            'user_id' => $id,
            'role_id' => $role_id
          ]);
          $roleUser->save();
        }
      }

      $roles_atual = RoleUser::where('user_id', $id)->get();
      foreach ($roles_atual as $atual) {
        if(!in_array($atual->role_id, $roles)){
          $atual->delete();
        }
      }

      return redirect('/user')->with('success', 'Dados atualizados com sucesso!');
    }

    public function destroy($id)
    {
       $this->checkPermission();
       $user = User::find($id);
       $user->delete();

       return redirect('/user')->with('success', 'Militar excluido com sucesso!');
    }

    public function alteraSenha(Request $request)
    {

      $senhaAtual = $request->get('senha_atual');
      $novaSenha = $request->get('nova_senha');
      $confirmaSenha = $request->get('confirma_senha');

      $user = Auth::user();
      $user->password = Hash::make($novaSenha);
      $user->save();
      return back()->with('success', 'Senha alterada com sucesso!');
    }

    public function alteraSenhaComLogin(Request $request)
    {

      $request->validate([
        'senha_atual'=>'required',
        'nova_senha'=>'required',
        'confirma_senha'=>'required'
      ]);

      $user = Auth::user();

      if (Auth::attempt(['nro_policia' => $user->nro_policia, 'password' => $request->senha_atual]))
      {
        $senhaAtual = $request->get('senha_atual');
        $novaSenha = $request->get('nova_senha');
        $confirmaSenha = $request->get('confirma_senha');

        $user = Auth::user();
        $user->password = Hash::make($novaSenha);
        $user->save();
        // echo 'teste';
        Session::flash('success', 'Senha alterada com sucesso!');
        Auth::logout();
        return redirect('/login');
      }
      Auth::logout();
      return redirect('/login');
    }

    public function resetarSenhaView(){
      return view('auth.alterarSenhaPadrao');
    }

    public function resetarTodasAsSenhas()
    {
      // Get default limit
      $normalTimeLimit = ini_get("max_execution_time");

      // Set new limit
      ini_set("max_execution_time", 400);

      // Restore default limit
      ini_set("max_execution_time", $normalTimeLimit);

      set_time_limit(0);
      $users = User::all();
      $count = 0;
      foreach ($users as $user) {
        $user->password = Hash::make($user->nro_policia);
        $user->save();
      }
      return redirect()->intended('login')->with('success', 'Senhas resetadas com sucesso!');
    }

    public function resetSenha($user_id)
    {
      $user = User::find($user_id);
      $user->password = Hash::make($user->nro_policia);
      $user->save();
    }

    public function resetSenhaPost(Request $request)
    {
      $user = User::find($request->user_id);
      $user->password = Hash::make($user->nro_policia);
      $user->save();
    }

    public function logoff()
    {
      Auth::logout();
      Session::flush();
      return redirect("/login");
    }
}
