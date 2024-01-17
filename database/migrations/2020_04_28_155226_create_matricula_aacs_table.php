<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatriculaAacsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('matricula_aacs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('fato_id')->unsigned();
            $table->integer('aac_id')->unsigned();
            $table->string('funcao_pm')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('fato_id')
              ->references('id')
              ->on('fatos');

            $table->foreign('aac_id')
              ->references('id')
              ->on('aacs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('matricula_aacs');
    }
}
