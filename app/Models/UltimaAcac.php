<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UltimaAcac extends Model
{

    protected $table = 'ultima_acacs';

    // Libera os campos para atribuição em massa
    protected $fillable = [
        'ordem_servico',
        'data',
        'hora_inicio',
        'hora_final',
        'efetivo',
    ];

    public static function get_todos()
    {
        return self::all();
    }

    public static function get_ultimo()
    {
        return self::latest()->first();
    }

    public static function salvar_ultima_acac(array $dados)
    {
        if (
            !isset(
                $dados['ordem_servico'], 
                $dados['data'],
                $dados['hora_inicio'],
                $dados['hora_final'],
                $dados['efetivo']
            )
        ) {
            throw new \InvalidArgumentException(
                'Dados incompletos para salvar a última ACAc'
            );
        }

        return self::create([
            'ordem_servico' => $dados['ordem_servico'],
            'data' => $dados['data'],
            'hora_inicio' => $dados['hora_inicio'],
            'hora_final' => $dados['hora_final'],
            'efetivo' => $dados['efetivo'],
        ]);
    }

}
