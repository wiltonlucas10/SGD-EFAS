<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResponsavelPelotao extends Model
{
  public function pelotao()
  {
      return $this->belongsTo('App\Pelotao', 'pelotao_id');
  }

  public function militar()
  {
      return $this->belongsTo('App\Militar', 'responsavel_id');
  }
}
