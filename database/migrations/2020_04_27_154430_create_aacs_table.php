<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAacsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aacs', function (Blueprint $table) {
            $table->increments('id');
            $table->datetime('data_hora');
            $table->integer('status_acc_id')->unsigned();
            $table->string('descricao');
            $table->string('observacoes')->nullable();
            $table->foreign('status_acc_id')
              ->references('id')
              ->on('status_accs');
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
        Schema::dropIfExists('aacs');
    }
}
