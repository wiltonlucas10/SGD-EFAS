<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\DadosMilitar;
use App\User;
use App\RoleUser;
use App\Pelotao;
use App\Militar;

class ImportController extends Controller
{

  public function index()
  {
    return view('import.index');
  }

  public function ajax(Request $request)
  {
      $path = $request->filename;
      // echo $path;
      // echo 'Path:'.$path.' role:'.$request->role.' curso:'.$request->curso;
      // var_dump($request);
      // exit();
      $rows = [];
      $count = 0;
      if(Storage::exists($path)){
        // exit();
        $file_handle = fopen(storage_path("app/".$path), 'r');
        while (!feof($file_handle)) {
            $row = fgetcsv($file_handle, 0, ',');
            if(is_array($row) && is_numeric($row[0])){
              // echo "string";
              try{
                $user = User::where('nro_policia', $row[0])->first();
                if($user != null) {
                  // echo "O N° ".$row[0]." já está cadastrado no sistema.<br>";
                  $militar = $user->militar;
                  $militar->novo = false;
                  $militar->count = $count;
                  $rows[$count++] = $militar;
                  if(is_null(RoleUser::where('user_id', '=', $user->id)->first()) ){

                    // $roleUser = new RoleUser();
                    // $roleUser->role_id = $request->role_id; //Id atribui a permissão
                    // $roleUser->user_id = $user->id;
                    // $roleUser->save();
                    // echo "Permissão atribuida.";
                  }
                }elseif (!is_numeric($row[0])) {
                  // echo "Linha inválida<br>";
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
                  $militar->curso_id = $request->curso;
                  $militar->pgrad_id = $row[3];
                  $militar->sexo = $row[4];
                  $militar->pelotao_id = $row[5];
                  $militar->save();

                  $dm = new DadosMilitar();
                  $dm->militar_id = $militar->id;
                  $dm->save();

                  $roleUser = new RoleUser();
                  $roleUser->role_id = $request->role;
                  $roleUser->user_id = $user->id;
                  $roleUser->save();

                  // echo "O N° ".$row[0]." cadastrado com sucesso!<br>";
                  $militar->novo = true;
                  $militar->count = $count;
                  $rows[$count++] = $militar;
                }
              }catch(Exception $e){
                // echo "Erro ao inserir o ".$row[0]." =>".$e;
              }
            }else{
              // echo "Linha inválida<br>";
            }
        }
        fclose($file_handle);
      }else{
        echo "Nenhum arquivo encontrado!";
      }

      return view('import/import-militares', compact('rows'));
  }

}
