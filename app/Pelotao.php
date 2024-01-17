<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pelotao extends Model
{

    protected static function boot()
    {
        parent::boot();

        static::retrieved(function($model){

          if($model->ca != null && $model->curso_id == 5){ //verifica se é do interior
            $model->titulo = $model->titulo." - ".$model->ca->titulo;
            $model->titulo = str_replace('TURMA', 'Pelotão', $model->titulo);
          }

        });
    }

    public function curso()
    {
        return $this->belongsTo('App\Curso');
    }

    public function ca()
    {
        return $this->belongsTo('App\CA', 'c_a_id');
    }


    public function militares()
    {
        return $this->hasMany('App\Militar');
    }
}
