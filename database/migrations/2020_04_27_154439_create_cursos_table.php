<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCursosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo');
            $table->string('descricao');
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('cursos')->insert(
            array(
              'titulo' => 'CFSD' ,
              'descricao' => 'Curso de formação de Soldados')
          );

        DB::table('cursos')->insert(
            array(
              'titulo' => 'CFS' ,
              'descricao' => 'Curso de formação de Sargentos')
          );

        DB::table('cursos')->insert(
            array(
              'titulo' => 'CFO' ,
              'descricao' => 'Curso de formação de Oficiais')
          );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cursos');
    }
}
