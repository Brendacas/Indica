<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMunicipiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();
            $table->integer('COD_MUN6');
            $table->string('MUNICIPIO');
            $table->integer('CODIGO_DA_MESORREGIAO');
            $table->string('NOME_DA_MESORREGIAO');
            $table->integer('CODIGO_DA_MICRORREGIAO');
            $table->string('NOME_DA_MICRORREGIAO');
            $table->integer('CODIGO_DA_REGIAO_GEOGRAFICAIMED');
            $table->string('NOME_DA_REGIAO_GEOGRAFICA_IMEDIA');
            $table->integer('CODIGO_DA_REGIÃOGEOGRAFICAINTE');
            $table->string('NOME_DA_REGIAO_GEOGRAFICA_INTERM');
            $table->string('NOME_DA_REGIAO_RURAL_SEGUNDO_CLASSIFICA');
            $table->string('REGIAO_RURAL_SEGUNDO_CLASSIFICA');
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
        Schema::dropIfExists('municipios');
    }
}
