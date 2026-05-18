<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'nome', 'nro_policia', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'remember_token',
    ];

    public function militar()
    {
        return $this->hasOne('App\Militar');
    }

    public static function buscar_nome_por_id($id)
    {
        $registro = self::find($id);
        return $registro ? $registro->nome : null;
    }

    public static function buscar_nome_completo_por_id($id)
    {
      $registro = self::find($id);
      return $registro ? $registro->militar->nome_completo : null;
    }

    public static function buscar_pgrad_por_id($id)
    {
      $registro = self::with('militar.pgrad')->find($id);
      return $registro && $registro->militar && $registro->militar->pgrad
        ? $registro->militar->pgrad->sigla
        : null;
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasPermission($permission)
    {

      // return $this->hasAnyRoles($permission->roles);
      foreach ($this->roles as $role) {
        foreach ($role->permissions as $p) {
          if($p->name == $permission->name) return true;
        }
      }
      return false;
    }

    public function hasAnyRoles($roles)
    {
      if(is_array($roles) || is_object($roles)){
        foreach ($roles as $role) {
          return $this->roles->contains('label', $role->label);
        }
      }
      return $this->roles->contains('label', $roles);
    }

    public function adminlte_image()
    {
        if($this->militar != null){
          return $this->militar->getUrlFoto();
        }
        return 'https://www.unipulse.tokyo/en/wp-content/plugins/all-in-one-seo-pack/images/default-user-image.png';
    }

    public function adminlte_desc()
    {
        return $this->militar != null? $this->militar->pgrad->sigla.' '.strtoupper($this->militar->nome_completo): '';
    }



    // Deprecated
    public function getAvaliacao()
    {
      $adpe = AdpeAvaliacao::where('status', 'publicada')->first();
      // echo ;
      // exit();

      if(Storage::exists('av-discentes.csv')){
        if($this->nro_policia == null) return null;
        $notas = $this->getNotas();
        if(is_null($notas))return null;
        return array_key_exists($this->nro_policia, $notas)?$notas[$this->nro_policia]:null;
      }elseif (!is_null($adpe)) {
        try{
          return $this->militar->adpe($adpe->id);
        }catch(Exception $e){
          return  null;
        }
      }
      else{
        return  null;
      }
    }

    public function getCurso(){
      //Seleciona o curso que o militar está ligado, se não estiver ligado a nenhum curso mostra o formulario para selecionar o curso desejado
      $user = $this;
      if($user->militar != null && $user->militar->curso_id != null){ //para liberar acesso a todos os cursos o militar nao deve estar ligado a nenhum curso, ou seja na tabela militar coluna curso_id = null;
        return $user->militar->curso_id;
      }
      return null;
      // Fim da seleção de curso
    }

    public function getAdpePublicada()
    {
      $curso = $this->getCurso();
      $adpe = AdpeAvaliacao::where('status', 'publicada')
      ->where('curso_id', 'like', is_null($curso)?'%':$curso)
      ->first();


      try{
          return is_null($adpe)?null:$this->militar->adpe($adpe->id);
      }catch(Exception $e){
        return  null;
      }
    }

    // Deprecated
    public function getNota()
    {
      // $adpe = AdpeAvaliacao::where('status', 'publicada')->first();
      // return $adpe->id;
      return is_null($this->getAvaliacao())?null:$this->getAvaliacao()->nota();
    }


    // Deprecated
    public function getClassificacao()
    {
      return is_null($this->getAvaliacao())?null:$this->getAvaliacao()->classificacao;
    }


    // Deprecated
    public function getNotas()
    {
      if(Storage::exists('av-discentes.csv')){
        return $this->readCSV(storage_path('app/av-discentes.csv'),array('delimiter' => ','));
      }else{
        return  null;
      }
    }


    // Deprecated
    private function readCSV($csvFile, $array)
    {
        $file_handle = fopen($csvFile, 'r');
        while (!feof($file_handle)) {
            $row = fgetcsv($file_handle, 0, $array['delimiter']);
            if(is_array($row)){

              $dados['classificacao'] = $row[0];
              $dados['nota'] = $row[4];
              $line_of_text[strval($row[2])] = (object) $dados;
            }
        }
        fclose($file_handle);
        return $line_of_text;
    }

}
