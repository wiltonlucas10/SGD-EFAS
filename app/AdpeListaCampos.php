<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdpeListaCampos extends Model
{
  protected $dates = ['created_at', 'deleted_at'];

  public function adpe()
  {
    return $this->belongsTo('\App\AdpeAvaliacao', 'adpe_avaliacao_id');
  }

  public function campo()
  {
    return $this->belongsTo('\App\AdpeCampo', 'adpe_campo_id');
  }
}
