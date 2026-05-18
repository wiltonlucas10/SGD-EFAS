<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('label', 50)->unique();
            $table->text('description');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('role_id')->unsigned();
            $table->integer('user_id')->unsigned();

            $table->foreign('role_id')
              ->references('id')
              ->on('roles')
              ->onDelete('cascade');

            $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');

            $table->timestamps();
        });

        DB::table('roles')->insert(
            array(
                'id' => 999,
                'label' => 'SuperUser',
                'description' => 'O SuperUser tem o poder de acessar todo e qualquer arquivo ou funcionalidade do sistema. '
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 1,
                'label' => 'Discente EFSd',
                'description' => 'Alunos do curso de formação de Soldados'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 2,
                'label' => 'Discente EFAS',
                'description' => 'Alunos do curso de formação de Sargentos'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 3,
                'label' => 'Discente CFO',
                'description' => 'Alunos do curso de formação de Oficiais'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 4,
                'label' => 'Discente CHO',
                'description' => 'Alunos do curso de formação de Oficiais CHO'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 6,
                'label' => 'Monitor Turmas EFAS',
                'description' => 'Monitor Turmas da escola de formação de sargentos'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 7,
                'label' => 'Chefe de curso EFAS',
                'description' => 'Chefe de curso da escola de formação de sargentos'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 8,
                'label' => 'Coordenador CA EFAS',
                'description' => 'Chefe de curso da escola de formação de sargentos'
            )
        );

        DB::table('roles')->insert(
            array(
                'id' => 9,
                'label' => 'Comandante EFAS',
                'description' => 'Comandante da escola de formação de sargentos'
            )
        );

        DB::table('role_user')->insert(
            array(
                'role_id' => 999,
                'user_id' => 1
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
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
    }
}
