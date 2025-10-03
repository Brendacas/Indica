<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Calculo;
class Municipio extends Model
{
    use HasFactory;
   

    protected $fillabel = [
        'COD_MUN6',
        'MUNICIPIO',
        'CODIGO_DA_MESORREGIAO',
        'NOME_DA_MESORREGIAO',
        'CODIGO_DA_MICRORREGIAO',
        'NOME_DA_MICRORREGIAO',
        'CODIGO_DA_REGIAO_GEOGRAFICAIMED',
        'NOME_DA_REGIAO_GEOGRAFICA_IMEDIA',
        'CODIGO_DA_REGIÃOGEOGRAFICAINTE',
        'NOME_DA_REGIAO_GEOGRAFICA_INTERM',
        'NOME_DA_REGIAO_RURAL_SEGUNDO_CLASSIFICA',
        'REGIAO_RURAL_SEGUNDO_CLASSIFICA',
    ];
    

    public function calculos(){
        return $this->hasMany(Calculo::class);
    }
}
