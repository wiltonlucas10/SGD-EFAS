<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUltimaAcacsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ultima_acacs', function (Blueprint $table) {
            $table->id();
            $table->integer('ordem_servico');
            $table->date('data');
            $table->time('hora_inicio');
            $table->time('hora_final');
            $table->integer('efetivo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ultima_acacs');
    }
}
