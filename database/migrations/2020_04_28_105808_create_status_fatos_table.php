<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusFatosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('status_fatos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo');
            $table->string('descricao');
            $table->timestamps();
        });

        DB::table('status_fatos')->insert(
            array(
              'id' => 1,
              'titulo' => 'Aguardando decisão',
              'descricao' => 'Aguardando decisão do responsável.'
            ),
            array(
              'id' => 2,
              'titulo' => 'Arquivado com registro',
              'descricao' => 'Arquivado com registro'
            ),
            array(
              'id' => 3,
              'titulo' => 'Arquivado sem registro',
              'descricao' => 'Arquivado sem registro'
            ),
            array(
              'id' => 4,
              'titulo' => 'Dar Ciência',
              'descricao' => 'Dar Ciência.'
            ),
            array(
              'id' => 5,
              'titulo' => 'Interpelado',
              'descricao' => 'Fato interpelado.'
            ),
            array(
              'id' => 6,
              'titulo' => 'AAC',
              'descricao' => 'Fato será escalado para Atividade de Adequação de Comportamento.'
            ),
            array(
              'id' => 7,
              'titulo' => 'AAC abonada',
              'descricao' => 'ACC abonada pelo responsável'
            ),
            array(
              'id' => 8,
              'titulo' => 'ACC Paga',
              'descricao' => 'Atividade de adequação de conduta cumprida.'
            ),
            array(
              'id' => 9,
              'titulo' => 'Comunicação Disciplinar',
              'descricao' => 'O fato será convertido em comunicação disciplinar.'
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
        Schema::dropIfExists('status_fatos');
    }
}
