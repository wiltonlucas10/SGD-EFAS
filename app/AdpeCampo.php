<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdpeCampo extends Model
{
  protected $dates = ['created_at', 'deleted_at'];

  public function permission()
  {
    return $this->belongsTo('App\Permission', 'permission_id');
  }


  public static function deletarItem($id)
  {
      return self::destroy($id);
  }


}
