<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDadosMilitarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dados_militars', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('militar_id')->unsigned();
            $table->string('nome_pai')->nullable();
            $table->string('nome_mae')->nullable();
            $table->integer('estado_civil_id')->unsigned()->nullable();
            $table->string('nome_conjuge')->nullable();
            $table->date('data_nascimento')->nullable();
            $table->string('cpf', 14)->nullable();
            $table->string('rg',14)->nullable();
            $table->integer('escolaridade_id')->unsigned()->nullable();
            $table->string('formacao_academica')->nullable();
            $table->string('naturalidade')->nullable();
            $table->string('endereco_origem')->nullable();
            $table->string('bairro_origem')->nullable();
            $table->integer('cidade_origem_id')->unsigned()->nullable();
            $table->string('complemento_origem')->nullable();
            $table->string('opm_origem')->nullable();
            $table->string('endereco_atual')->nullable();
            $table->string('bairro_atual')->nullable();
            $table->integer('cidade_atual_id')->unsigned()->nullable();
            $table->string('complemento_atual')->nullable();
            $table->string('habilidades')->nullable();
            $table->string('categoria_cnh')->nullable();
            $table->string('categoria_credenciamento')->nullable();

            $table->foreign('militar_id')
              ->references('id')
              ->on('militars')->onDelete('cascade');

            $table->foreign('estado_civil_id')
              ->references('id')
              ->on('estado_civils');

            $table->foreign('escolaridade_id')
              ->references('id')
              ->on('escolaridades');

            $table->foreign('cidade_origem_id')
              ->references('id')
              ->on('cidades');

            $table->foreign('cidade_atual_id')
              ->references('id')
              ->on('cidades');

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
        Schema::dropIfExists('dados_militars');
    }
}
