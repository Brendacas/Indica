<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CSV;
use App\Models\Calculo;
use App\Models\Municipio;

class CsvController extends Controller
{
    // ------ RETORNA A VISUALIZACAO DA VIEW
    public function arquivo_csv() {
        return view('auth.profile.arquivo_csv');
    }

    // ------ UPLOAD DO ARQUIVO CSV
    public function uploadCSV(Request $request) {
        $arquivo_csv = new CSV;
        if($request->hasFile('csv') && $request->file('csv')->isValid()){
            $requestCSV = $request->csv;
            $extension = $requestCSV->extension();
            $csvName = md5($requestCSV->getClientOriginalName() . strtotime("now") . "." . $extension);
            $requestCSV->move(public_path('Arquivo_CSV'), $csvName);

            $objeto = fopen("../public/Arquivo_CSV/$csvName", 'r');
            while(($dados = fgetcsv($objeto, 1000, ";")) !== FALSE ){
                $MES_teste                    = utf8_encode($dados[6]);
                $ANO_teste                    = utf8_encode($dados[7]);

                $arquivo_csv->csv = $csvName;
                $arquivo_csv->mes = $MES_teste;
                $arquivo_csv->ano = $ANO_teste;
            }
        }

        $arquivo_csv->save();
        return redirect('/lista_csv');
    }

    // ------ DELETAR ARQUIVO DO BANCO DE DADOS
    public function destroyCSV($id){
        CSV::findorFail($id)->delete();
        return redirect('/lista_csv')->with('msg', 'vazou');
    }

    public function store($id){
        $name = CSV::findorFail($id);
        $aux = 0;
        $csvName = $name->csv;

        $objeto = fopen("../public/Arquivo_CSV/$csvName", 'r');
        //fgetcsv($objeto, 10000, ",");
        while(($dados = fgetcsv($objeto, 1000, ";")) !== FALSE ){
         
                $aux += 1;
                $municipio_id           = utf8_encode($dados[0]);
                $ABERTURA_RANK          = utf8_encode($dados[1]);
                $ARRECADACAO_RANK       = utf8_encode($dados[2]);
                $BANCARIA_RANK          = utf8_encode($dados[3]);
                $EMPREGOS_RANK          = utf8_encode($dados[4]);
                $INDICA_MEDIA           = utf8_encode($dados[5]);
                $MES                    = utf8_encode($dados[6]);
                $ANO                    = utf8_encode($dados[7]);

                $ABERTURA_RANK          = str_replace(",", ".", $ABERTURA_RANK);
                $ARRECADACAO_RANK       = str_replace(",", ".", $ARRECADACAO_RANK);
                $BANCARIA_RANK          = str_replace(",", ".", $BANCARIA_RANK);
                $EMPREGOS_RANK          = str_replace(",", ".", $EMPREGOS_RANK);
                $INDICA_MEDIA           = str_replace(",", ".", $INDICA_MEDIA);

                $info_calculo = New Calculo;
                $info_calculo->municipio_id            = $municipio_id;
                $info_calculo->ABERTURA_RANK           = $ABERTURA_RANK;
                $info_calculo->ARRECADACAO_RANK        = $ARRECADACAO_RANK;
                $info_calculo->BANCARIA_RANK           = $BANCARIA_RANK;
                $info_calculo->EMPREGOS_RANK           = $EMPREGOS_RANK;
                $info_calculo->INDICA_MEDIA            = $INDICA_MEDIA;
                $info_calculo->MES                     = $MES;
                $info_calculo->ANO                     = $ANO;
                $info_calculo->RANK                    = 0;
                $info_calculo->RANK_SAE                = 0;
                $info_calculo->RANK_SAF                = 0;
                $info_calculo->RANK_SAB                = 0;
                $info_calculo->RANK_SMT                = 0;
                $info_calculo->save();
            
        }

        for( $i = 1, $j = 0 ; $i < $aux ; $i++ ){
            $rank = Calculo::where('MES', '=', $MES)
            ->orderBy('INDICA_MEDIA', 'desc')
            ->get();
            $info_calculo = Calculo::find($rank[$i]['id']);

            if ( $info_calculo->INDICA_MEDIA != 0 )
                $info_calculo->RANK = $i;
            else {
                $info_calculo->RANK = $i - $j;
                $j++;
            }

            $info_calculo->save();
        }

        for( $i = 1, $j = 0  ; $i < $aux ; $i++ ){
            $rank = Calculo::where('MES', '=', $MES)
            ->orderBy('ABERTURA_RANK', 'desc')
            ->get();
            $info_calculo = Calculo::find($rank[$i]['id']);
            

            if ( $info_calculo->ABERTURA_RANK != 0 )
                $info_calculo->RANK_SAE = $i;
            else {
                $info_calculo->RANK_SAE = $i - $j;
                $j++;
        }

            $info_calculo->save();
        }

        for( $i = 1, $j = 0  ; $i < $aux ; $i++ ){
            $rank = Calculo::where('MES', '=', $MES)
            ->orderBy('ARRECADACAO_RANK', 'desc')
            ->get();
            $info_calculo = Calculo::find($rank[$i]['id']);
           
            if ( $info_calculo->ARRECADACAO_RANK != 0 )
                $info_calculo->RANK_SAF = $i;
            else {
                $info_calculo->RANK_SAF = $i - $j;
                $j++;
            }
            $info_calculo->save();
        }

        for( $i = 1, $j = 0  ; $i < $aux ; $i++ ){
            $rank = Calculo::where('MES', '=', $MES)
            ->orderBy('BANCARIA_RANK', 'desc')
            ->get();
            $info_calculo = Calculo::find($rank[$i]['id']);
            $info_calculo->RANK_SAB = $i;

            if ( $info_calculo->BANCARIA_RANK != 0 )
                $info_calculo->RANK_SAB = $i;
            else {
                $info_calculo->RANK_SAB = $i - $j;
                $j++;
            }
            $info_calculo->save();
        }

        for( $i = 1, $j = 0  ; $i < $aux ; $i++ ){
            $rank = Calculo::where('MES', '=', $MES)
            ->orderBy('EMPREGOS_RANK', 'desc')
            ->get();
            $info_calculo = Calculo::find($rank[$i]['id']);

            if ( $info_calculo->EMPREGOS_RANK != 0 )
                $info_calculo->RANK_SMT = $i;
            else {
                $info_calculo->RANK_SMT = $i - $j;
                $j++;
            }
            $info_calculo->save();
        }

       

        CSV::findorFail($id)->delete();

        return redirect('/lista_csv')
            ->with('mensagem', 'Dados cadastrado com sucesso!');
    }

    public function municipioShow() {
        return view('auth.profile.municipio');
    }

    public function municipioStore(Request $request) {
        $arquivo = $_FILES["file"]["tmp_name"];
        $nome    = $_FILES["file"]["name"];

        $ext = explode(".", $nome);
        $extensao = end($ext);

        if($extensao != "csv"){
            echo "Extensão invalida";
        } else {
            $objeto = fopen($arquivo, 'r');
            while(($dados = fgetcsv($objeto, 1000, ";")) !== FALSE ){
                while(($dados = fgetcsv($objeto, 1000, ";")) !== FALSE ){
                    $COD_MUN6                                   = utf8_encode($dados[0]);
                    $COD_MUN7                                   = utf8_encode($dados[1]);
                    $MUNICIPIO                                  = utf8_encode($dados[2]);
                    $CODIGO_DA_MESORREGIAO                      = utf8_encode($dados[3]);
                    $NOME_DA_MESORREGIAO                        = utf8_encode($dados[4]);
                    $CODIGO_DA_MICRORREGIAO                     = utf8_encode($dados[5]);
                    $NOME_DA_MICRORREGIAO                       = utf8_encode($dados[6]);
                    $CODIGO_DA_REGIAO_GEOGRAFICAIMED            = utf8_encode($dados[7]);
                    $NOME_DA_REGIAO_GEOGRAFICA_IMEDIA           = utf8_encode($dados[8]);
                    $CODIGO_DA_REGIAOGEOGRAFICAINTE             = utf8_encode($dados[9]);
                    $NOME_DA_REGIAO_GEOGRAFICA_INTERM           = utf8_encode($dados[10]);
                    $NOME_DA_REGIAO_RURAL_SEGUNDO_CLASSIFICA    = utf8_encode($dados[11]);
                    $REGIAO_RURAL_SEGUNDO_CLASSIFICA            = utf8_encode($dados[12]);

                    $info_municipio = New Municipio;
                    $info_municipio->id                                         = $COD_MUN7;
                    $info_municipio->COD_MUN6                                   = $COD_MUN6;
                    $info_municipio->MUNICIPIO                                  = $MUNICIPIO;
                    $info_municipio->CODIGO_DA_MESORREGIAO                      = $CODIGO_DA_MESORREGIAO;
                    $info_municipio->NOME_DA_MESORREGIAO                        = $NOME_DA_MESORREGIAO;
                    $info_municipio->CODIGO_DA_MICRORREGIAO                     = $CODIGO_DA_MICRORREGIAO;
                    $info_municipio->NOME_DA_MICRORREGIAO                       = $NOME_DA_MICRORREGIAO;
                    $info_municipio->CODIGO_DA_REGIAO_GEOGRAFICAIMED            = $CODIGO_DA_REGIAO_GEOGRAFICAIMED;
                    $info_municipio->NOME_DA_REGIAO_GEOGRAFICA_IMEDIA           = $NOME_DA_REGIAO_GEOGRAFICA_IMEDIA;
                    $info_municipio->CODIGO_DA_REGIÃOGEOGRAFICAINTE             = $CODIGO_DA_REGIAOGEOGRAFICAINTE;
                    $info_municipio->NOME_DA_REGIAO_GEOGRAFICA_INTERM           = $NOME_DA_REGIAO_GEOGRAFICA_INTERM;
                    $info_municipio->NOME_DA_REGIAO_RURAL_SEGUNDO_CLASSIFICA    = $NOME_DA_REGIAO_RURAL_SEGUNDO_CLASSIFICA;
                    $info_municipio->REGIAO_RURAL_SEGUNDO_CLASSIFICA            = $REGIAO_RURAL_SEGUNDO_CLASSIFICA;

                    $info_municipio->save();
                }
            }
        }
    }
}
