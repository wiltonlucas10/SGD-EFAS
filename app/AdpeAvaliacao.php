<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdpeAvaliacao extends Model
{
  protected $dates = ['data_inicio', 'data_final', 'created_at', 'deleted_at'];

  public function lista_campos()
  {
    return $this->hasMany('\App\AdpeListaCampos', 'adpe_avaliacao_id');
  }

  public function curso()
  {
    return $this->belongsTo('\App\Curso');
  }
  public function lista_militares()
  {
    return $this->hasMany('\App\AdpesMilitar');
  }

  public function classificacao()
  {
    return $this->lista_militares->orderBy('nota', 'desc');
  }


  public function militares()
  {
    return $this->belongsToMany('App\Militar', 'adpes_militars', 'adpe_avaliacao_id', 'militar_id');
  }

  public static function isOpen()
  {
    $adpe = AdpeAvaliacao::where('status', 'aberta')->first();
    return is_null($adpe)?FALSE:TRUE;
  }

  public function getOpen()
  {
    return AdpeAvaliacao::where('status', 'aberta')->first();
  }

  public function getPublicada()
  {
    return AdpeAvaliacao::where('status', 'publicada')->first();
  }

  public function militarDestaque()
  {

    return \App\Militar::selectRaw('militars.id, militars.nome_completo, militars.user_id, militars.pgrad_id,
    (SELECT sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao) /10 from adpe_militar_campos where adpe_militar_campos.adpes_militar = adpes_militars.id)
    +
    (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) /10 from adpe_militar_funcaos where adpe_militar_funcaos.adpes_militar = adpes_militars.id)
     as nota')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->where('adpes_militars.adpe_avaliacao_id', $this->id)
    ->orderBy('nota', 'DESC')
    ->limit(3)
    ->get();
    // return Militar::selectRaw('militars.id, militars.user_id, militars.nome_completo, militars.pgrad_id, pelotao_id, pelotaos.titulo, (sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao) + (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) FROM adpe_militar_funcaos WHERE adpe_militar_funcaos.adpes_militar = adpes_militars.id))/10 as nota')
    // ->join('pelotaos', 'militars.pelotao_id', 'pelotaos.id')
    // ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    // ->leftJoin('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    // // ->leftJoin('adpe_militar_funcaos', 'adpe_militar_funcaos.adpes_militar', 'adpes_militars.id')
    // ->where('titulo', 'like', '%Turma%')
    // ->where('adpes_militars.adpe_avaliacao_id', $this->id)
    // ->groupBy('militars.id')
    // ->orderBy('nota', 'desc')
    // ->limit(3)
    // ->get();
  }

  public function turmaDestaque()
  {
    return Pelotao::selectRaw('pelotaos.id, pelotaos.titulo, sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao)+ (SELECT sum(adpe_militar_funcaos.valor * adpe_militar_funcaos.pontuacao) FROM adpe_militar_funcaos WHERE adpes_militars.adpe_avaliacao_id = '. $this->id.') as nota_media')
    ->join('militars', 'militars.pelotao_id', 'pelotaos.id')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->join('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    // ->join('adpe_militar_funcaos', 'adpe_militar_funcaos.adpes_militar', 'adpes_militars.id')
    ->where('titulo', 'like', '%Turma%')
    ->where('adpes_militars.adpe_avaliacao_id', $this->id)
    ->groupBy('pelotaos.id')
    ->orderBy('nota', 'desc')
    ->limit(3)
    ->get();
  }

  public function caDestaque()
  {
    return CA::selectRaw('c_a_s.id, c_a_s.color, c_a_s.titulo, pelotaos.id, sum(adpe_militar_campos.valor * adpe_militar_campos.pontuacao)/10 as nota_media')
    ->join('pelotaos', 'c_a_s.id', 'pelotaos.c_a_id')
    ->join('militars', 'militars.pelotao_id', 'pelotaos.id')
    ->join('adpes_militars', 'adpes_militars.militar_id', 'militars.id')
    ->join('adpe_militar_campos', 'adpe_militar_campos.adpes_militar', 'adpes_militars.id')
    ->where('pelotaos.titulo', 'like', '%Turma%')
    ->where('adpes_militars.adpe_avaliacao_id', $this->id)
    ->groupBy('c_a_s.id')
    ->orderBy('nota', 'desc')
    ->limit(3)
    ->get();
  }

}
