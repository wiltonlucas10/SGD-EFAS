<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pelotao;
use Illuminate\Support\Facades\Storage;

class AvaliacaoController extends Controller
{
    public function index()
    {
          $militares = (Pelotao::where('titulo', 'like', '%11%')->first())->militares;
          $nota_turma = 0;
          foreach ($militares as $m) {
            $m->nota = rand(10,100);
            $nota_turma += $m->nota;
          }
          $nota_media = $nota_turma / $militares->count();
          return view('avaliacao.index', compact('militares', 'nota_media'));
    }

    public function form()
    {
      $itens_form[] = (object) array(
                            'descricao' => 'A Cada 05 Servicos' ,
                            'pontos' => 10,
                            'id' => 1);
      $itens_form[] = (object) array(
                            'descricao' =>'Atividade de Iniciativa' ,
                            'pontos' => 30,
                            'id' => 2);

      $itens_form[] = (object) array(
                            'descricao' =>'Ocorrência de destaque Atuação Positiva' ,
                            'pontos' => 30,
                            'id' => 3);

      $itens_form[] = (object) array(
                            'descricao' =>'NOVO CAMPO' ,
                            'pontos' => 30,
                            'id' => 4);

      $itens_form[] = (object) array(
                            'descricao' =>'NOVO CAMPO' ,
                            'pontos' => 30,
                            'id' => 4);

      $itens_form[] = (object) array(
                            'descricao' =>'NOVO CAMPO' ,
                            'pontos' => 30,
                            'id' => 4);

      $itens_form[] = (object) array(
                            'descricao' =>'NOVO CAMPO' ,
                            'pontos' => 30,
                            'id' => 4);

      $itens_form[] = (object) array(
                            'descricao' =>'NOVO CAMPO' ,
                            'pontos' => 30,
                            'id' => 4);

      return view('avaliacao.form', compact('itens_form'));
    }

    public function sheet()
    {
      if(Storage::exists('av-discentes.csv')){
        print_r($this->getNota('1776830'));
      }else{
        return  "Planilha de notas não encontrada";
      }
    }

    public function getNota($nro_policia)
    {
      if(Storage::exists('av-discentes.csv')){
        $notas = $this->getNotas();
        return $notas[$nro_policia];
      }else{
        return  null;
      }
    }

    public function getAvaliacao($nro_policia)
    {
      if(Storage::exists('av-discentes.csv')){
        $notas = $this->getNotas();
        return $notas[$nro_policia];
      }else{
        return  null;
      }
    }

    public function getNotas()
    {
      if(Storage::exists('av-discentes.csv')){
        return $this->readCSV(storage_path('app/av-discentes.csv'),array('delimiter' => ','));
      }else{
        return  null;
      }
    }

    private function readCSV($csvFile, $array)
    {
        $file_handle = fopen($csvFile, 'r');
        while (!feof($file_handle)) {
            $row = fgetcsv($file_handle, 0, $array['delimiter']);
            if(is_array($row))
            $line_of_text[strval($row[2])] = $row[4];
        }
        fclose($file_handle);
        return $line_of_text;
    }

    public function sheetGoogle()
    {
      $spreadsheet_url="https://docs.google.com/spreadsheets/d/e/2PACX-1vRHciX19wOlJgl7Cfnh4bgu0nKUMzPEs5o059XjBW434zSqbHGWnrM2GTuxqwUszdwc2RDJwgEMgYgr/pub?gid=302334975&single=true&output=csv";

      if(!ini_set('default_socket_timeout', 15)) echo "<!-- unable to change socket timeout -->";

      if (($handle = fopen($spreadsheet_url, "r")) !== FALSE) {
          while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
              $spreadsheet_data[] = $data;
          }
          fclose($handle);
      }
      else
          die("Problem reading csv");
    }
}
