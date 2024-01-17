<?php

namespace App;
use Illuminate\Support\Facades\Auth;
use App\User;


use Illuminate\Database\Eloquent\Model;

class Mensagem extends Model
{

  protected $dates = ['visualizacao', 'created_at', 'updated_at'];

  public function remetente()
  {
    return $this->belongsTo('App\Militar', 'remetente_id');
  }

  public function destinatario()
  {
    return $this->belongsTo('App\Militar', 'destinatario_id');
  }

  public function countNovas()
  {
    $user = Auth::user();
    if($user->militar == null) return 0;
    return Mensagem::where('destinatario_id', $user->militar->id)->where('visualizacao', null)->count();
  }

  public function allMine($qtdItensPage = 15)
  {
    return Mensagem::where('destinatario_id', Auth::user()->militar->id)->paginate($qtdItensPage);
  }

  public function novas()
  {
    return  Mensagem::where('destinatario_id', Auth::user()->militar->id)->where('visualizacao', null)->get();
  }
}
