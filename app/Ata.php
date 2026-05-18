<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ata extends Model
{
  use SoftDeletes;
  protected $table = 'atas';

  // protected $dates = ['data_hora', 'created_at', 'updated_at', 'deleted_at'];

  public function redator()
  {
    return $this->belongsTo('App\User', 'user_id');
  }

  public function orador()
  {
    return $this->belongsTo('App\Militar', 'militar_id');
  }

  public function curso()
  {
    return $this->belongsTo('App\Curso', 'curso_id');
  }
}