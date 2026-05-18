<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class Viagem extends Model
{
    use SoftDeletes;
    protected $dates = [
        'data_ida', 
        'data_volta', 
        'data_destino', 
        'data_retorno_apm', 
        'data_sis_destino', 
        'data_sis_apm', 
        'data_despacho'
    ];

    public function status()
    {
        return $this->belongsTo('App\StatusViagem', 'status_viagem_id');
    }

    public function countValidar()
    {
        $user = Auth::user();
        
        if (Gate::denies('viagem-manager')) { // testa se tem permissão de gerenciar os fatos
            
            $queryPel = ResponsavelPelotao::where(
                'responsavel_id', 
                $user->militar->id
            )->get();
            
            foreach ($queryPel as $p) {
                $pelotoes[] = $p->pelotao_id;// se não tem, pega os pelotoes que é responsável.
            }
        
            if (!isset($pelotoes)) 
            $pelotoes = [];
      
            $count = Viagem::selectRaw(
                'viagems.id, viagems.militar_id, viagems.status_viagem_id'
                )
                ->join('militars', 'viagems.militar_id', '=', 'militars.id')
                ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
                ->whereIn('pelotao_id', $pelotoes)
                ->where('status_viagem_id', 1)
                ->count();

        }else{
            $count = Viagem::where('status_viagem_id', 1)
                ->join('militars', 'viagems.militar_id', '=', 'militars.id')
                ->where(
                    'militars.curso_id', 
                    'like', 
                    is_null($user->militar) || is_null($user->militar->curso_id)
                        ? '%'
                        : $user->militar->curso_id
                )
                ->count(); // se tiver mostra todos os fatos
        }
    
        if($count == 0) return null;
        
        return $count;
    }

    public function militar()
    {
        return $this->belongsTo('App\Militar', 'militar_id', 'id');
    }
    public function despachante()
    {
        return $this->belongsTo('App\Militar', 'despachante_id');
    }
}
