<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CA extends Model
{
  public function pelotoes()
  {
      return $this->hasMany('App\Pelotao');
  }
}
