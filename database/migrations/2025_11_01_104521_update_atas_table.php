<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAtasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('atas', function (Blueprint $table) {
            // Adicionar nova coluna num_ata
            $table->integer('num_ata')->after('id');

            // Remover colunas antigas
            $table->dropForeign(['orador_id']);
            $table->dropColumn(['orador_id', 'data_hora']);

            // Adicionar novas colunas (NOT NULL)
            $table->unsignedInteger('supervisor1_id')->after('redator_id');
            $table->unsignedInteger('supervisor2_id')->after('supervisor1_id');
            $table->unsignedInteger('fiscal_id')->after('supervisor2_id');
            $table->unsignedInteger('proximo_supervisor1_id')->after('fiscal_id');
            $table->unsignedInteger('proximo_supervisor2_id')->after('proximo_supervisor1_id');
            $table->unsignedInteger('proximo_fiscal_id')->after('proximo_supervisor2_id');

            $table->date('data')->after('local');
            $table->date('data_proxima_chamada')->after('data');
            $table->time('hora_inicial')->after('data_proxima_chamada');
            $table->time('hora_final')->after('hora_inicial');
            $table->time('hora_proxima_chamada')->after('hora_final');

            $table->string('fardamento')->after('hora_proxima_chamada');
            $table->string('local_proxima_chamada')->after('fardamento');
            $table->string('instrucao')->after('local_proxima_chamada');

            // Chaves estrangeiras
            $table->foreign('supervisor1_id')->references('id')->on('militars');
            $table->foreign('supervisor2_id')->references('id')->on('militars');
            $table->foreign('fiscal_id')->references('id')->on('militars');
            $table->foreign('proximo_supervisor1_id')->references('id')->on('militars');
            $table->foreign('proximo_supervisor2_id')->references('id')->on('militars');
            $table->foreign('proximo_fiscal_id')->references('id')->on('militars');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('atas', function (Blueprint $table) {
            // Remover novas chaves estrangeiras
            $table->dropForeign(['supervisor1_id']);
            $table->dropForeign(['supervisor2_id']);
            $table->dropForeign(['fiscal_id']);
            $table->dropForeign(['proximo_supervisor1_id']);
            $table->dropForeign(['proximo_supervisor2_id']);
            $table->dropForeign(['proximo_fiscal_id']);

            // Remover novas colunas
            $table->dropColumn([
                'num_ata',
                'supervisor1_id', 'supervisor2_id', 'fiscal_id',
                'proximo_supervisor1_id', 'proximo_supervisor2_id', 'proximo_fiscal_id',
                'data', 'data_proxima_chamada',
                'hora_inicial', 'hora_final', 'hora_proxima_chamada',
                'fardamento', 'local_proxima_chamada'
            ]);

            // Restaurar colunas antigas
            $table->unsignedInteger('orador_id');
            $table->dateTime('data_hora');

            $table->foreign('orador_id')->references('id')->on('militars');
        });
    }
}
