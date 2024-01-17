<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFatosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fatos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tipo_fato_id')->unsigned();
            $table->integer('comunicado_id')->unsigned();
            $table->integer('comunicante_id')->unsigned();
            $table->integer('testemunha_id')->unsigned()->nullable();
            $table->integer('decisao_fato_id')->unsigned()->nullable();
            $table->datetime('data_hora');
            $table->string('local');
            $table->text('descricao');
            $table->text('interpelacao_comunicante')->nullable();
            $table->text('pergunta_comunicante')->nullable();
            $table->text('resposta_comunicante')->nullable();
            $table->text('interpelacao_comunicado')->nullable();
            $table->text('pergunta_comunicado')->nullable();
            $table->text('resposta_comunicado')->nullable();
            $table->integer('status_fato_id')->unsigned()->default(1);
            $table->text('observacoes')->nullable();
            $table->integer('despachante_id')->unsigned()->nullable();
            $table->datetime('data_despacho')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tipo_fato_id')
              ->references('id')
              ->on('tipo_fatos');

            $table->foreign('comunicado_id')
              ->references('id')
              ->on('militars')->onDelete('cascade');

            $table->foreign('comunicante_id')
              ->references('id')
              ->on('militars');

            $table->foreign('testemunha_id')
              ->references('id')
              ->on('militars');

            $table->foreign('decisao_fato_id')
              ->references('id')
              ->on('decisao_fatos');

            $table->foreign('status_fato_id')
              ->references('id')
              ->on('status_fatos');

            $table->foreign('despachante_id')
              ->references('id')
              ->on('militars');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fatos');
    }
}
