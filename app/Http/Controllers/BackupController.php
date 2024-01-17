<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
      $path = "/home/alferes/backup";
      $diretorio = dir($path);

      echo "Lista de Arquivos do diretório '<strong>".$path."</strong>':<br />";
      while($arquivo = $diretorio -> read()){
      echo "<a href='".$path.$arquivo."'>".$arquivo."</a><br />";
      }
      $diretorio -> close();
    }
}
