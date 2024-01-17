<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAvaliacaoSaudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('avaliacao_saudes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('avaliado_id')->unsigned();
            $table->integer('cadastrador_id')->unsigned();
            $table->date('data_avaliacao');
            $table->decimal('peso', 5, 2);
            $table->integer('altura');
            $table->integer('cintura');
            $table->integer('quadril');
            $table->string('observacoes');
            $table->integer('idade_avaliado');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('avaliado_id')
              ->references('id')
              ->on('users');
            $table->foreign('cadastrador_id')
              ->references('id')
              ->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('avaliacao_saudes');
    }
}
