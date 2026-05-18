<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Notification;

class Militar extends Model
{

  use SoftDeletes;
  protected $dates = ['update_at', 'deleted_at', 'data_inclusao'];


  protected $fillable = [
    'id',
    'nome_completo'
  ];

  public function user()
  {
    return $this->belongsTo('App\User', 'user_id');
  }

  public function curso()
  {
    return $this->belongsTo('App\Curso', 'curso_id');
  }

  public function dados()
  {
    return $this->hasOne('App\DadosMilitar');
  }

  public function fatos()
  {
    return $this->hasMany('App\Fato', 'comunicado_id')->where('status_fato_id', '<>', 3)->orderBy('data_hora', 'desc');
  }

  #Modificação feita no dia 26/02/25 [Giovanelli, Alexsander]
  #Exclui da contagem fatos que possuem status de excluído.
  public function countPositivos()
  {
    return $this->hasMany('App\Fato', 'comunicado_id')->where('tipo_fato_id', '1')->where('status_fato_id', '<>', 1)->where('status_fato_id', '<>', 3)->where('status_fato_id', '<>', 10)->count();
  }

  public function countNegativos()
  {
    return $this->hasMany('App\Fato', 'comunicado_id')->where('tipo_fato_id', '2')->where('status_fato_id', '<>', 1)->where('status_fato_id', '<>', 3)->where('status_fato_id', '<>', 10)->count();
  }

  public function countNeutros()
  {
    return $this->hasMany('App\Fato', 'comunicado_id')->where('tipo_fato_id', '3')->where('status_fato_id', '<>', 1)->where('status_fato_id', '<>', 3)->where('status_fato_id', '<>', 10)->count();
  }

  public function responsavel_pelotoes()
  {
    return $this->hasMany('App\ResponsavelPelotao', 'responsavel_id');
  }

  public function pelotao()
  {
    return $this->belongsTo('App\Pelotao', 'pelotao_id');
  }

  public function pgrad()
  {
    return $this->belongsTo('App\Pgrad', 'pgrad_id');
  }

  public function getUrlFoto()
  {
    $nro_policia = $this->user->nro_policia;
    $nro_cortado = substr($nro_policia, 0, -1);
    if (Storage::disk('local')->exists('public/avatar/' . $nro_policia . '.jpg')) {

      $imagePath = 'public/avatar/' . $nro_policia . '.jpg';
      $imageData = base64_encode(Storage::disk('local')->get($imagePath));
      $imageSrc = 'data:image/jpeg;base64,' . $imageData;

      return $imageSrc;

      //return Storage::disk('local')->url('public/avatar/'.$nro_policia.'.jpg');
    } else {
      // return asset("https://www.sistemaspm.mg.gov.br/smds/javax.faces.resource/
      //   dynamiccontent.properties.xhtml;jsessionid=92445CFF4DBE79B3C9DBE96843F26CCF?ln=
      //   primefaces&v=6.1&pfdrid=9267dae9df592c32fab2e53a0e9a5a58&pfdrt=sc&numeroServidor=
      //   $nro_cortado&tamanho=miniatura&pfdrid_c=true");
      return asset('img/militar.png');
    }
  }

  public function notification()
  {
    $roles = Auth::user()->roles;
    $roles_id = [];
    foreach ($roles as $r) {
      $role_ids[] = $r->id;
    }
    $notifications = Notification::selectRaw('notifications.id, notifications.text, notifications.title')
      ->where('created_at', '>', date('Y-m-d', strtotime(date('Y-m-d') . ' - 7 days')))
      ->whereIn('notifications.role_id', $role_ids)->get();
    foreach ($notifications as $n) {
      if (NotificationView::where('militar_id', Auth::user()->militar->id)->where('notification_id', $n->id)->first() == null) {
        return ($n);
      }
      ;
    }

    return null;
  }

  public function adpes()
  {
    return $this->hasMany('App\AdpesMilitar');
  }

  public function adpe($id)
  {
    return AdpesMilitar::where('adpe_avaliacao_id', $id)->where('militar_id', $this->id)->first();
  }

  public function getPelotoes()
  {
    return ResponsavelPelotao::where('responsavel_id', $this->id)->get();
  }

  public function getPelotoesIds()
  {
    foreach ($this->getPelotoes() as $p) {
      $pelotoes[] = $p->pelotao_id; // se não tem pega os pelotoes que é responsável
    }
    return $pelotoes;
  }

  //retorna todos os discentes
  public static function discentes_efsd()
  {
    return Militar::selectRaw('militars.id, militars.pgrad_id, militars.pelotao_id, militars.user_id, militars.nome_completo')
      ->join('users', 'users.id', '=', 'militars.user_id')
      ->join('role_user', 'users.id', '=', 'role_user.user_id')
      ->where('role_user.role_id', 1);
  }

  //retorna todos os discentes
  public static function discentes($curso)
  {
    return Militar::selectRaw('militars.id, militars.pgrad_id, militars.pelotao_id, militars.user_id, militars.nome_completo')
      ->join('users', 'users.id', '=', 'militars.user_id')
      ->join('role_user', 'users.id', '=', 'role_user.user_id')
      ->where('role_user.role_id', 1)
      ->where('militars.curso_id', $curso);
  }
}
