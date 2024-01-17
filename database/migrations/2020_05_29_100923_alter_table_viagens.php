<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableViagens extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('viagems', function (Blueprint $table) {
          // $table->integer('status_viagem_id')->unsigned()->default(1)->change();
          // $table->date('data_destino')->nullable()->change();
          // $table->string('hora_destino')->nullable()->change();
          // $table->string('nome_militar_destino')->nullable()->change();
          // $table->string('nro_militar_destino')->nullable()->change();
          // $table->string('telefone_destino')->nullable()->change();
          // $table->date('data_retorno_apm')->nullable()->change();
          // $table->string('hora_retorno_apm')->nullable()->change();
          // $table->string('nome_militar_apm')->nullable()->change();
          // $table->string('nro_militar_apm')->nullable()->change();
          // $table->datetime('data_sis_destino')->nullable()->change();
          // $table->datetime('data_sis_apm')->nullable()->change();
          // $table->integer('despachante_id')->nullable()->change();
          // $table->date('data_despacho')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('viagems', function (Blueprint $table) {
            //
        });
    }
}
