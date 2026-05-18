<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\User;
use App\Militar;
use App\DadosMilitar;
use App\RoleUser;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index');
    }

    public function ajax(Request $request)
    {
        $path = $request->filename;
        $militares = [];
        $count = 0;

        if (!Storage::exists($path)) {
            return response("Nenhum arquivo encontrado!", 404);
        }

        $file_handle = fopen(storage_path("app/" . $path), 'r');

        while (($row = fgetcsv($file_handle, 0, ',')) !== false) {

            if (!$row || !isset($row[0]) || !is_numeric($row[0])) {
                continue;
            }

            try {
                // Recupera ou cria usuário
                $user = User::firstOrCreate(
                    ['nro_policia' => $row[0]],
                    [
                        'nome'     => $row[1],
                        'password' => Hash::make($row[0])
                    ]
                );

                // Recupera militar existente ou cria novo
                $militar = Militar::where('user_id', $user->id)->first();
                $novo = false;

                if (!$militar) {
                    $militar = new Militar;
                    $militar->user_id = $user->id;
                    $militar->nome_completo = $row[2];
                    $militar->pgrad_id = $row[3];
                    $militar->sexo = $row[4];
                    $militar->curso_id = $request->curso;
                    $militar->pelotao_id = $row[5];
                    $militar->save();
                    $novo = true;
                }

                // Garante dados militares
                DadosMilitar::firstOrCreate(['militar_id' => $militar->id]);

                // Garante role do usuário
                RoleUser::firstOrCreate(['user_id' => $user->id, 'role_id' => $request->role]);


                // Adiciona sempre à variável de apoio
                $militares[] = [
                    'count'       => ++$count,
                    'nro_policia' => $militar->user->nro_policia ?? '',
                    'nome_completo' => $militar->nome_completo ?? '',
                    'pgrad_id'       => $militar->pgrad->sigla ?? '',
                    'pelotao_id'     => $militar->pelotao->titulo ?? '',
                    'novo'        => $novo,
                ];

            } catch (\Exception $e) {
                Log::error("Erro ao processar linha CSV: " . $e->getMessage());
            }
        }

        fclose($file_handle);

        return view('import/import-militares', ['militares' => $militares]);
    }
}
