<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMensagemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mensagems', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('remetente_id')->unsigned();
            $table->integer('destinatario_id')->unsigned();
            $table->string('assunto');
            $table->text('texto');
            $table->date('visualizacao')->nullable();
            $table->timestamps();

            $table->foreign('destinatario_id')
                        ->references('id')
                        ->on('militars');

            $table->foreign('remetente_id')
                        ->references('id')
                        ->on('militars');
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
        Schema::dropIfExists('mensagems');
    }
}
