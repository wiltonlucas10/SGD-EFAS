<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMilitarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('militars', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nome_completo');
            $table->integer('curso_id')->unsigned()->nullable();
            $table->integer('user_id')->unsigned();
            $table->integer('pgrad_id')->unsigned();
            $table->integer('pelotao_id')->unsigned()->nullable();
            $table->date('data_inclusao');
            $table->enum('sexo', ['m', 'f']);
            $table->string('vestiario', 3)->nullable();
            $table->string('armario', 4)->nullable();
            $table->date('data_baixa')->nullable();
            $table->enum('situacao', ['Ativo', 'Inativo'])->default('Ativo');

            $table->foreign('curso_id')
                        ->references('id')
                        ->on('cursos');

            $table->foreign('user_id')
                        ->references('id')
                        ->on('users');

            $table->foreign('pgrad_id')
                        ->references('id')
                        ->on('pgrads');

            $table->foreign('pelotao_id')
                        ->references('id')
                        ->on('pelotaos');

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
        Schema::dropIfExists('militars');
    }
}
