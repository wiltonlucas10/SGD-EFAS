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
            $model->titulo = str_replace('PELOTÃO', 'Pelotão', $model->titulo);
          }

        });
    }

    public static function idsPelotoes()
    {
        return self::whereNotNull('c_a_id')->pluck('id')->toArray();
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

    public static function getTituloById($id)
    {
        $pelotao = self::with(['ca', 'curso'])->find($id);

        if (!$pelotao) {
            return null; // ou throw new \Exception("Pelotão não encontrado");
        }

        $titulo = $pelotao->titulo;

        // Aplica a lógica de formatação que você já tinha
        if ($pelotao->ca != null && $pelotao->curso_id == 5) {
            $titulo .= " - " . $pelotao->ca->titulo;
            $titulo = str_replace('PELOTÃO', 'Pelotão', $titulo);
        }

        return $titulo;
    }
}
