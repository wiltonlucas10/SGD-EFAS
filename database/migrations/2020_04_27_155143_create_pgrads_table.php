<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePgradsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pgrads', function (Blueprint $table) {
            $table->increments('id');
            $table->string('sigla', 8);
            $table->string('graduacao', 17);
        });


        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Cel',
              'graduacao' => 'Coronel'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Ten Cel',
              'graduacao' => 'Tenente Coronel'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Maj',
              'graduacao' => 'Major'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Cap',
              'graduacao' => 'Capitão'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => '1 Ten',
              'graduacao' => '1° Tenente'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => '2 Ten',
              'graduacao' => '2° Tenente'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Asp',
              'graduacao' => 'Aspirante'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Al CHO',
              'graduacao' => 'Aluno CHO'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Cad',
              'graduacao' => 'Cadete 3°Ano'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Cad',
              'graduacao' => 'Cadete 2°Ano'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Cad',
              'graduacao' => 'Cadete 1°Ano'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Sub Ten',
              'graduacao' => 'Sub Tenente'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => '1 Sgt',
              'graduacao' => '1° Sargento'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => '2 Sgt',
              'graduacao' => '2° Sargento'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => '3 Sgt',
              'graduacao' => '3° Sargento'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Cb',
              'graduacao' => 'Cabo'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Sd',
              'graduacao' => 'Soldado'
            )
        );
        DB::table('pgrads')->insert(
            array(
              'sigla' => 'Sd 2Cl',
              'graduacao' => 'Soldado 2° Classe'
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
        Schema::dropIfExists('pgrads');
    }
}
