<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCalculosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipio_id')->constrained('municipios');
            $table->DOUBLE('ABERTURA_RANK');
            $table->DOUBLE('ARRECADACAO_RANK');
            $table->DOUBLE('BANCARIA_RANK');
            $table->DOUBLE('EMPREGOS_RANK');
            $table->DOUBLE('INDICA_MEDIA');
            $table->integer('ANO');
            $table->integer('MES');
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
        Schema::dropIfExists('calculos');
    }
}
