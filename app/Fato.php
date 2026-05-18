<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Fato extends Model
{
    use SoftDeletes;

    protected $dates = ['data_hora', 'data_despacho', 'created_at', 'deleted_at'];

    // Função para atualizar justificativa
    public static function atualizarJustificativa($id, $justificativa, $dataJustificativa)
    {
        return self::where('id', $id)
            ->update([
                'justificativa_comunicado' => $justificativa,
                'data_justificativa_comunicado' => $dataJustificativa,
            ]);
    }

    public function comunicado()
    {
        return $this->belongsTo('App\Militar', 'comunicado_id');
    }

    public function comunicante()
    {
        return $this->belongsTo('App\Militar', 'comunicante_id');
    }

    public function despachante()
    {
        return $this->belongsTo('App\Militar', 'despachante_id');
    }

    public function testemunha()
    {
        return $this->belongsTo('App\Militar', 'testemunha_id');
    }

    public function tipo_fato()
    {
        return $this->belongsTo('App\TipoFato');
    }

    public function status()
    {
        return $this->belongsTo('App\StatusFato', 'status_fato_id');
    }

    public function matricula_aac()
    {
        return $this->hasOne('App\MatriculaAac');
    }

    public function countValidar()
    {
        $user = Auth::user();
        if (Gate::denies('fato-manager')) { // testa se tem permissão de gerenciar os fatos
            $queryPel = ResponsavelPelotao::where('responsavel_id', $user->militar->id)->get();
            foreach ($queryPel as $p) {
                $pelotoes[] = $p->pelotao_id; // se não tem pega os pelotoes que é responsável
            }
            if (!isset($pelotoes)) $pelotoes = [];
            $fatos = Fato::selectRaw('fatos.id, fatos.comunicado_id, fatos.tipo_fato_id, fatos.comunicante_id, fatos.data_hora')
                ->join('militars', 'fatos.comunicado_id', '=', 'militars.id')
                ->join('pelotaos', 'militars.pelotao_id', '=', 'pelotaos.id')
                ->whereIn('pelotao_id', $pelotoes)
                ->where('status_fato_id', 1)
                ->count();
        } else {
            $fatos = Fato::join('militars', 'fatos.comunicado_id', '=', 'militars.id')
                ->where('status_fato_id', 1)
                ->where('militars.curso_id', 'like', is_null($user->militar) || is_null($user->militar->curso_id) ? '%' : $user->militar->curso_id)
                ->count(); // se tiver mostra todos os fatos do curso do militar
        }

        if ($fatos == 0) return null;
        return $fatos;
    }

    

    public function getUrlFoto()
    {
        // Verifica se comunicado, user e nro_policia existem
        if (
            !isset($this->comunicado) ||
            !isset($this->comunicado->user) ||
            !isset($this->comunicado->user->nro_policia)
        ) {
            return asset('img/default-user-image.png');
        }

        $nro_policia = $this->comunicado->user->nro_policia;
        $nro_cortado = substr($nro_policia, 0, -1);

        if (Storage::disk('local')->exists("public/avatar/{$nro_policia}.jpg")) {
            $imagePath = "public/avatar/{$nro_policia}.jpg";
            $imageData = base64_encode(Storage::disk('local')->get($imagePath));
            return 'data:image/jpeg;base64,' . $imageData;
        } else {
            return "https://www.sistemaspm.mg.gov.br/smds/javax.faces.resource/dynamiccontent.properties.xhtml;jsessionid=92445CFF4DBE79B3C9DBE96843F26CCF?ln=primefaces&v=6.1&pfdrid=9267dae9df592c32fab2e53a0e9a5a58&pfdrt=sc&numeroServidor={$nro_cortado}&tamanho=miniatura&pfdrid_c=true";
        }
    }

}
