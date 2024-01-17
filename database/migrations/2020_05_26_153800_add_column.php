<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dados_militars', function (Blueprint $table) {
            $table->string('telefone1');
            $table->string('tipo_telefone1');

            $table->string('telefone2');
            $table->string('tipo_telefone2');

            $table->string('telefone3');
            $table->string('tipo_telefone3');

            $table->string('marca_armamento1');
            $table->string('modelo_armamento1');
            $table->string('serial_armamento1');
            $table->string('craf_armamento1');

            $table->string('marca_armamento2');
            $table->string('modelo_armamento2');
            $table->string('serial_armamento2');
            $table->string('craf_armamento2');

            $table->string('marca_veiculo1');
            $table->string('modelo_veiculo1');
            $table->string('cor_veiculo1');
            $table->string('placa_veiculo1');

            $table->string('marca_veiculo2');
            $table->string('modelo_veiculo2');
            $table->string('cor_veiculo2');
            $table->string('placa_veiculo2');

            $table->string('funcao_pm');


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dados_militars', function (Blueprint $table) {
             $table->dropColumn('nro_curso');
        });
    }
}
