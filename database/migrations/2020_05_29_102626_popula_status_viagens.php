<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PopulaStatusViagens extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('status_viagems')->insert(
            array(
                'id' => 1,
                'titulo' => 'Solicitada',
                'descricao' => 'Solicitada'
            )
        );
        DB::table('status_viagems')->insert(
            array(
                'id' => 2,
                'titulo' => 'Autorizada',
                'descricao' => 'Autorizada'
            )
        );
        DB::table('status_viagems')->insert(
            array(
                'id' => 3,
                'titulo' => 'No destino',
                'descricao' => 'No destino'
            )
        );
        DB::table('status_viagems')->insert(
            array(
                'id' => 4,
                'titulo' => 'Na APM / Concluída',
                'descricao' => 'Na APM / Concluída'
            )
        );
        DB::table('status_viagems')->insert(
            array(
                'id' => 5,
                'titulo' => 'Cancelada',
                'descricao' => 'Cancelada pelo Solicitante'
            )
        );
        DB::table('status_viagems')->insert(
            array(
                'id' => 9,
                'titulo' => 'Não Autorizada',
                'descricao' => 'Não Autorizada'
            )
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('status_viagems', function (Blueprint $table) {
            //
        });
    }
}
