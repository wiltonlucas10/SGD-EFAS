<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAtasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('atas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('descricao');
            $table->text('conteudo');

            $table->integer('curso_id')->unsigned();
            $table->integer('redator_id')->unsigned();
            $table->integer('orador_id')->unsigned();

            $table->foreign('curso_id')
            ->references('id')
            ->on('cursos');

            $table->foreign('redator_id')
            ->references('id')
            ->on('users');

            $table->foreign('orador_id')
            ->references('id')
            ->on('militars');

            $table->string('local');
            $table->datetime('data_hora');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('atas');
    }
}
