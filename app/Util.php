<?php

namespace App;


class Util
{

  // Coloca o nome funcional em negrito HTML
    public static function negritoFuncional($nome_Completo, $nome_funcional)
    {
      $anf = explode(' ', $nome_funcional);
      $anc = explode(' ', $nome_Completo);
      $nome = '';
      foreach ($anc as $n) {
        if(in_array($n, $anf)) {
          $nome .= " <strong>".$n."</strong>";
        }else{
          $nome .= " ".$n;
        }
      }
      return(trim($nome));
    }
    // Coloca o nome funcional em negrito HTML
    public static function negritoFuncional2($militar)
    {
      $anf = explode(' ', $militar->user->nome);
      $anc = explode(' ', $militar->nome_completo);
      $nome = '';
      foreach ($anc as $n) {
        if(in_array($n, $anf)) {
          $nome .= " <strong>".$n."</strong>";
        }else{
          $nome .= " ".$n;
        }
      }
      return(trim($nome));
    }

}
