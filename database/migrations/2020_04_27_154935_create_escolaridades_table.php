<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEscolaridadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('escolaridades', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo');
            $table->timestamps();
        });

        DB::table('escolaridades')->insert(
            array(
              'titulo' => 'Ensino Médio',
            ),
            array(
              'titulo' => 'Sequencial',
            ),
            array(
              'titulo' => 'Superior Incompleto',
            ),
            array(
              'titulo' => 'Superior Completo',
            ),
            array(
              'titulo' => 'Mestrado',
            ),
            array(
              'titulo' => 'Doutorado',
            ),
            array(
              'titulo' => 'Pós Doutorado',
            )
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('escolaridades');
    }
}
