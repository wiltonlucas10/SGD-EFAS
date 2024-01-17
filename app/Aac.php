<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aac extends Model
{

  use SoftDeletes;
  protected $dates = ['data_hora', 'created_at', 'updated_at', 'deleted_at'];

  public function status()
  {
    return $this->belongsTo('App\StatusAcc', 'status_acc_id');
  }

  public function matriculas()
  {
      return $this->hasMany('App\MatriculaAac');
  }


}
