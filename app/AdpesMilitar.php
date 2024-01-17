<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdpesMilitar extends Model
{
  protected $dates = [ 'created_at', 'deleted_at'];

  public function dados()
  {
    return $this->hasMany('\App\AdpeMilitarCampo', 'adpes_militar');
  }

  public function adpe()
  {
    return $this->belongsTo('\App\AdpeAvaliacao', 'adpe_avaliacao_id');
  }

  public function funcoesDesempenhadas()
  {
    return $this->hasMany('\App\AdpeMilitarFuncaos', 'adpes_militar');
  }

  public function nota()
  {
    $nota = 0;
    foreach ($this->dados as $campo) {
      $nota += $campo->valor * $campo->pontuacao;
    }
    foreach ($this->funcoesDesempenhadas as $funcao) {
      $nota += $funcao->valor * $funcao->pontuacao;
    }
    return $nota / 10;
  }

  public function getColor()
  {
    // var_dump($this->nota());
    // exit();
    $meses = $this->adpe->data_inicio->diffInMonths($this->adpe->data_final) + 1;

    // $meses = 6;
    if($this->nota() >= 2.13*$meses){
       //azul
       return 'bg-primary';
    }elseif($this->nota() >= 1.26*$meses){
       //amarela
       return 'bg-warning';
    }else{
      //vermelho
      return 'bg-danger';
    }
  }

}
