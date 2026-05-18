<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DadosMilitar extends Model
{
  public function cidade()
  {
    return $this->belongsto('\App\Cidade', 'cidade_atual_id');
  }

  public function militar()
  {
    return $this->belongsto('\App\Militar', 'militar_id');
  }

  public function cidadeOrigem()
  {
    return $this->belongsTo('\App\Cidade', 'cidade_origem_id');
  }

}
