<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permissions', function (Blueprint $table) {
          $table->increments('id');
          $table->string('label', 50);
          $table->string('name', 50);
          $table->text('description');
          $table->timestamps();
          $table->softDeletes();
      });

      Schema::create('permission_role', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('permission_id')->unsigned();
          $table->integer('role_id')->unsigned();

          $table->foreign('permission_id')
            ->references('id')
            ->on('permissions')
            ->onDelete('cascade');

          $table->foreign('role_id')
            ->references('id')
            ->on('roles')
            ->onDelete('cascade');

          $table->timestamps();
      });

      // ----------------------------------------------Usuários-------------------------------------------------------------------


      DB::table('permissions')->insert(
          array(
              'label' => 'Alterar permissões dos militares',
              'name' => 'user-manager',
              'description' => 'Esta permissão pertimite conceder ou retirar permissões dos militares cadastrados no sistema.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Cadastrar Militar',
              'name' => 'create-user',
              'description' => 'Cadastrar novos Militares no sistema.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Editar Militar',
              'name' => 'edit-user',
              'description' => 'Cadastrar novos Militares no sistema.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Listar Militares',
              'name' => 'read-user',
              'description' => 'Cadastrar novos Militares no sistema.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Excluir Militar',
              'name' => 'excluir-user',
              'description' => 'Cadastrar novos Militares no sistema.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Criar CFA',
              'name' => 'create-fato',
              'description' => 'Criar CFA.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'read CFA',
              'name' => 'read-fato',
              'description' => 'Ver CFAs.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'edit CFA',
              'name' => 'edit-fato',
              'description' => 'Editar CFAs.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Excluir CFA',
              'name' => 'excluir-fato',
              'description' => 'Apagar CFA.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Gerenciar CFAs',
              'name' => 'fato-manager',
              'description' => 'Gerenciar CFA.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'VAlidar CFAs',
              'name' => 'validar-fato',
              'description' => 'Permissão de validar os fatos cadastrados.'
          )
      );
      // ************************** AACS

      DB::table('permissions')->insert(
          array(
              'label' => 'Criar AAC',
              'name' => 'create-aac',
              'description' => 'Criar Atividades de Adequação de Comportamento'
          )
      );

      DB::table('permissions')->insert(
          array(
              'label' => 'read AAC',
              'name' => 'read-aac',
              'description' => 'Visualizar Atividades de Adequação de Comportamento'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'edit AAC',
              'name' => 'edit-aac',
              'description' => 'Permissão para criar atividades de adequação de conduta.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Excluir AAC',
              'name' => 'excluir-aac',
              'description' => 'Apagar atividades de adequação de conduta..'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Cancelar AAC',
              'name' => 'cancelar-aac',
              'description' => 'Cancelar atividades de adequação de conduta.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Gerenciar AAC',
              'name' => 'aac-manager',
              'description' => 'Gerenciar atividades de adequação de conduta.'
          )
      );
      // ******************************************************** FIM AAC

      DB::table('permissions')->insert(
          array(
              'label' => 'Ver Time Line',
              'name' => 'time-line',
              'description' => 'Gerenciar atividades de adequação de conduta.'
          )
      );
      DB::table('permissions')->insert(
          array(
              'label' => 'Dashboard',
              'name' => 'dashboard',
              'description' => 'Visualizar estatisticas.'
          )
      );

      // -----------------------------------------------------------------------------------------------------------------
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
    }
}
