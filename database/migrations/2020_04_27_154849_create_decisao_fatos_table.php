<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDecisaoFatosTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('decisao_fatos', function (Blueprint $table) {
      $table->increments('id');
      $table->string('titulo');
      $table->string('mensagem');
      $table->timestamps();
      $table->softDeletes();

    });

    DB::table('decisao_fatos')->insert(
      array(
        'id' => 1,
        'titulo' => 'ACAC/ACC',
        'mensagem' => 'A CFA gerada por você foi convertida em ACAC.'
      )
    );
    DB::table('decisao_fatos')->insert(
      array(
        'id' => 2,
        'titulo' => 'Arquivar c/ Registro',
        'mensagem' => 'A CFA gerada por você foi arquivada com registro no livro do discente.'
      )
    );
    DB::table('decisao_fatos')->insert(
      array(
        'id' => 3,
        'titulo' => 'Arquivar s/ Registro',
        'mensagem' => 'A CFA gerada por você foi arquivada sem registro no livro do discente.'
      )
    );
    DB::table('decisao_fatos')->insert(
      array(
        'id' => 5,
        'titulo' => 'Dar ciência',
        'mensagem' => 'Dar ciência em suas CFAs.'
      )
    );
    DB::table('decisao_fatos')->insert(
      array(
        'id' => 6,
        'titulo' => 'Interpelar',
        'mensagem' => 'Proceder interpelação do discente.'
      )
    );
    DB::table('decisao_fatos')->insert(
      array(
        'id' => 4,
        'titulo' => 'Comunicar',
        'mensagem' => 'Fazer a Comunicação Disciplinar do discente.'
      )
    );
    DB::table('decisao_fatos')->insert(
      array(
        'id' => 7,
        'titulo' => 'Excluir',
        'mensagem' => 'Excluir o fato selecionado dos registros.'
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
    Schema::dropIfExists('decisao_fatos');
  }
}
