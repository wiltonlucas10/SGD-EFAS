<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MCItemController extends Controller
{
    //
    public function index()
    {
      $table = "<table class=\"table\">";

      $table .=  "<thead>";
      $table .=  "<tr>";
      $table .=  "<th>Unidade Responsável";
      $table .=  "</th>";
      $table .=  "<th> Número de Patrimônio";
      $table .=  "</th>";
      $table .=  "<th>Material";
      $table .=  "</th>";
      $table .=  "<th>Localização";
      $table .=  "</th>";
      $table .=  "</tr>";

      $table .=  "</thead>";
      foreach ($this->getMapaCarga() as $doc) {
        // var_dump($doc[0]);
        $row = explode(';', $doc[0]);
        if(!empty($row[0])){
          $table .=  "<tr>";
            $table .= "<td>";
              $table .= $row[0];
            $table .= "</td>";
            $table .= "<td>";
              $table .= $row[1];
            $table .= "</td>";
            $table .= "<td>";
              $table .= $row[2];
            $table .= "</td>";
            $table .= "<td>";
              $table .= isset($row[4])?$row[4]:'';
            $table .= "</td>";
          $table .= "</tr>";
        }
        // $row
      }
      $table .= "</table>";
      // echo $table;
      return view('mapa_carga.index', compact('table'));
    }

    private function getMapaCarga()
    {
      $pathMapaCarga = 'mapa-carga.csv';
      if(Storage::exists($pathMapaCarga)){
        $doc = $this->readCSV(storage_path('app/'.$pathMapaCarga),array('delimiter' => ','));
        if(is_null($doc))return null;
        return $doc;
      }
      else{
        return  null;
      }
    }

    private function readCSV($csvFile, $array)
    {
        $file_handle = fopen($csvFile, 'r');
        while (!feof($file_handle)) {
            $row = fgetcsv($file_handle, 0, $array['delimiter']);
            if(is_array($row)){
              $doc[] = $row;
            }
        }
        fclose($file_handle);
        return $doc;
    }
}
