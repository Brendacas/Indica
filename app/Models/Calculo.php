<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Municipio;
class Calculo extends Model
{
    use HasFactory;
    protected $fillabel = [
        'municipio_id',
        'ABERTURA_RANK',
        'ARRECADACAO_RANK',
        'BANCARIA_RANK',
        'EMPREGOS_RANK',
        'INDICA_MEDIA',
        'ANO',
        'MES'
    ];

    public function municipio(){
        return $this->belongsTo(Municipio::class);
    }
}
