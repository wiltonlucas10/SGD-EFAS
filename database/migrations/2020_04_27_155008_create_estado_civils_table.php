<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadoCivilsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estado_civils', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo');
            $table->timestamps();
        });


        DB::table('estado_civils')->insert(
            array(
              'titulo' => 'Solteiro(a)',
            ),
            array(
              'titulo' => 'Casado(a)',
            ),
            array(
              'titulo' => 'Divorciado(a)',
            ),
            array(
              'titulo' => 'Viuvo(a)',
            ),
            array(
              'titulo' => 'União Estavel',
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
        Schema::dropIfExists('estado_civils');
    }
}
