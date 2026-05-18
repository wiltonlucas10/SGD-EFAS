<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HistoricoFato extends Model
{
    public $timestamps = false;
    protected $dates = ['quando'];

    public function quem()
    {
        return $this->belongsTo('\App\User', 'user_id');
    }

    public function statusAntigo()
    {
        return $this->belongsTo(StatusFato::class, 'antigo');
    }

    public function statusNovo()
    {
        return $this->belongsTo(StatusFato::class, 'novo');
    }

}
