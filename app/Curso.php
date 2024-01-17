<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    public function pelotoes()
    {
        return $this->hasMany('App\Pelotao');
    }

}
