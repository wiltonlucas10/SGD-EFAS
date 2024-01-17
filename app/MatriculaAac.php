<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MatriculaAac extends Model
{
  use SoftDeletes;
  protected $dates = ['deleted_at'];

  public function fato()
  {
    return $this->belongsTo('App\Fato', 'fato_id');
  }

  public function aac()
  {
    return $this->belongsTo('App\Aac', 'aac_id');
  }
}
