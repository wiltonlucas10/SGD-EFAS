<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResposavelPelotaosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('responsavel_pelotaos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('responsavel_id')->unsigned();
            $table->integer('pelotao_id')->unsigned();
            $table->timestamps();

            $table->foreign('responsavel_id')
              ->references('id')
              ->on('militars')->onDelete('cascade');

            $table->foreign('pelotao_id')
              ->references('id')
              ->on('pelotaos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('resposavel_pelotaos');
    }
}
