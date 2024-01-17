<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoFatosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_fatos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo');
            $table->timestamps();
        });

        DB::table('tipo_fatos')->insert(
            array(
              'id' => 1,
              'titulo' => 'Positivo'
            ),
            array(
              'id' => 2,
              'titulo' => 'Negativo'
            ),
            array(
              'id' => 3,
              'titulo' => 'Neutro'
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
        Schema::dropIfExists('tipo_fatos');
    }
}
