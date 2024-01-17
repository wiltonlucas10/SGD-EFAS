<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusAccsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('status_accs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('titulo');
            $table->string('descricao');
        });


        DB::table('status_accs')->insert(
          array('id' => 1, 'titulo' => 'Aberta', 'descricao' => 'Aberta' ),
          array('id' => 2, 'titulo' => 'Fechada', 'descricao' => 'Fechada' ),
          array('id' => 3, 'titulo' => 'Cancelada', 'descricao' => 'cancelada' ),
          array('id' => 4, 'titulo' => 'Revisar', 'descricao' => 'Revisar' )
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('status_accs');
    }
}
