<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdpeMilitarFuncaos extends Model
{
    public function funcao()
    {
      return $this->belongsTo('\App\AdpeFuncao', 'adpe_funcaos_id');
    }
}
