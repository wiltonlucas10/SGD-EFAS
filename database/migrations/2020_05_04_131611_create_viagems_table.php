<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViagemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('viagems', function (Blueprint $table) {
            $table->increments('id');
            $table->string('destino');
            $table->date('data_ida');
            $table->date('data_volta');
            // $table->date('data_atu');
            $table->integer('militar_id')->unsigned();
            $table->integer('status_viagem_id')->unsigned();
            $table->date('data_destino')->nullable();
            $table->string('hora_destino')->nullable();
            $table->string('nome_militar_destino')->nullable();
            $table->string('nro_militar_destino')->nullable();
            $table->string('telefone_destino')->nullable();
            $table->date('data_retorno_apm')->nullable();
            $table->string('hora_retorno_apm')->nullable();
            $table->string('nome_militar_apm')->nullable();
            $table->string('nro_militar_apm')->nullable();
            $table->datetime('data_sis_destino')->nullable();
            $table->datetime('data_sis_apm')->nullable();
            $table->integer('despachante_id')->unsigned()->nullable();
            $table->integer('cidade_id')->unsigned()->nullable();
            $table->datetime('data_despacho')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('militar_id')
              ->references('id')
              ->on('militars');

            $table->foreign('status_viagem_id')
              ->references('id')
              ->on('status_viagems');

            $table->foreign('despachante_id')
              ->references('id')
              ->on('militars');

            $table->foreign('cidade_id')
              ->references('id')
              ->on('cidades');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('viagems');
    }
}
