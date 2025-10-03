<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Municipio;
use App\Models\Calculo;
use PDF;
use Illuminate\Support\Facades\DB;



class RelacionamentoController extends Controller
{
    public function consultas(Request $request){
        $calculos = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');
        $auxs = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');
        $fins = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');

    
        $name_municipio = $request->MUNICIPIO;
        $mes_incial = $request->MES;
        $mes_final = $request->MES_F;
        $ano_incial = $request->ANO;
        $ano_final = $request->ANO_F;

        if($request->MUNICIPIO){
            if($request->ANO == $request->ANO_F){
                if($request->ANO == $request->ANO_F){
                    if ($request->tipo == "Melhor") {
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                    ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                    ->orderBy('INDICA_MEDIA', 'DESC')->limit(2)->get();
                    } else if($request->tipo == "Pior") {
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                    ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                    ->orderBy('INDICA_MEDIA', 'ASC')->first();
                    } else{
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                ->orderBy('INDICA_MEDIA', 'DESC')->get();
                                
                    }  
                }    
            }

            else if($request->ANO < $request->ANO_F){
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->where('ANO', $request->ANO )
                                    ->whereBetween('MES', [$request->MES, '12' ] );
                                    
                              
                    if( ($request->ANO+1) <= ($request->ANO_F-1) ){
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('ANO', [$request->ANO+1, $request->ANO_F-1] );
                                    $calculos = $calculos->orderBy('ANO', 'ASC')->orderBy('MES', 'ASC')->get();
                                    
                                    
                    }
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                            ->where('ANO',  $request->ANO_F )
                            ->whereBetween('MES', ['1', $request->MES_F]);
                            $calculos = $calculos->orderBy('ANO', 'ASC')->orderBy('MES', 'ASC')->get();
                            
                         
            }
            else if($request->ANO > $request->ANO_F){
                $municipios = Municipio::orderBy('MUNICIPIO')->get();
                return view('consultas', compact('calculos', 'municipios', 'auxs', 'fins', 'name_municipio', 'mes_incial', 'mes_final', 'ano_incial', 'ano_final'));
            }
        }
    
    
        $indica= [];
        $mes = [];
        $ano = [];
        $calculos = $calculos->orderBy('MES', 'ASC')->orderBy('INDICA_MEDIA', 'ASC')->orderBy('ANO', 'ASC')->get();
        $municipios = Municipio::orderBy('MUNICIPIO')->get();
        $anos = DB::table('calculos')->distinct()->get('ANO');
        foreach ( $calculos as $calculo ){
            $indica[] = $calculo->INDICA_MEDIA;
            $mes[] = $calculo->MES;
            $ano[] = $calculo->ANO;
        }
  
 
        return view('consultas', compact('calculos', 'municipios', 'auxs', 'fins', 'name_municipio', 'mes_incial', 'mes_final', 'ano_incial', 'ano_final', 'anos', 'indica', 'mes', 'ano'));
    
    }

    public function relacionamento(Request $request){
        $calculos = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');
        $auxs = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');
        $fins = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');

        $name_municipio = $request->MUNICIPIO;
        $mes_incial = $request->MES;
        $mes_final = $request->MES_F;
        $ano_incial = $request->ANO;
        $ano_final = $request->ANO_F;

        if($request->MUNICIPIO){
            if($request->ANO == $request->ANO_F){
                if($request->ANO == $request->ANO_F){
                    if ($request->tipo == "Melhor") {
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                    ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                    ->orderBy('INDICA_MEDIA', 'DESC')->limit(2)->get();
                    } else if($request->tipo == "Pior") {
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                    ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                    ->orderBy('INDICA_MEDIA', 'ASC')->first();
                    } else if($request->tipo == "Nenhuma"){
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                ->orderBy('INDICA_MEDIA', 'DESC')->get();
                    }  
                }    
            }
            else if($request->ANO < $request->ANO_F){
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->where('ANO', $request->ANO )
                                    ->whereBetween('MES', [$request->MES, '12' ] );
                                    
                                
                    if( ($request->ANO+1) <= ($request->ANO_F-1) ){
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('ANO', [$request->ANO+1, $request->ANO_F-1] );
                                    $calculos = $calculos->orderBy('ANO', 'ASC')->orderBy('MES', 'ASC')->get();
                                    
                                
                    }
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                            ->where('ANO',  $request->ANO_F )
                            ->whereBetween('MES', ['1', $request->MES_F]);
                            $calculos = $calculos->orderBy('ANO', 'ASC')->orderBy('MES', 'ASC')->get();
                            
                          
            }
            else if($request->ANO > $request->ANO_F){
                $municipios = Municipio::orderBy('MUNICIPIO')->get();
                return view('relacionamento', compact('calculos', 'municipios', 'auxs', 'fins', 'name_municipio', 'mes_incial', 'mes_final', 'ano_incial', 'ano_final'));
            }
        }


        $indica= [];
        $mes = [];
        $ano = [];
        $calculos = $calculos->orderBy('MES', 'ASC')->orderBy('INDICA_MEDIA', 'ASC')->orderBy('ANO', 'ASC')->get();
        $municipios = Municipio::orderBy('MUNICIPIO')->get();
        $anos = DB::table('calculos')->distinct()->get('ANO');
        foreach ( $calculos as $calculo ){
            $indica[] = $calculo->INDICA_MEDIA;
            $mes[] = $calculo->MES;
            $ano[] = $calculo->ANO;
        }
  
 
        return view('relacionamento', compact('calculos', 'municipios', 'auxs', 'fins', 'name_municipio', 'mes_incial', 'mes_final', 'ano_incial', 'ano_final', 'anos', 'indica', 'mes', 'ano'));
    }

    public function gerarTabela(Request $request) {

        $calculos = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');
        $auxs = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');
        $fins = Calculo::join('municipios', 'municipios.id', '=', 'calculos.municipio_id');

         
        
        $name_municipio = $request->MUNICIPIO;
        $mes_incial = $request->MES;
        $mes_final = $request->MES_F;
        $ano_incial = $request->ANO;
        $ano_final = $request->ANO_F;

        if($request->MUNICIPIO){
            if($request->ANO == $request->ANO_F){
                if($request->ANO == $request->ANO_F){
                    if ($request->tipo == "Melhor") {
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                    ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                    ->orderBy('INDICA_MEDIA', 'DESC')->limit(2)->get();
                    } else if($request->tipo == "Pior") {
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                    ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                    ->orderBy('INDICA_MEDIA', 'ASC')->first();
                    } else{
                        $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                ->whereBetween('MES', [$request->MES, $request->MES_F] )
                                ->whereBetween('ANO', [$request->ANO, $request->ANO_F])
                                ->orderBy('INDICA_MEDIA', 'DESC')->get();
                    }  
                }    
            }        
                        

            else if($request->ANO < $request->ANO_F){
                    $calculos->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->where('ANO', $request->ANO )
                                    ->whereBetween('MES', [$request->MES, '12' ] );
                                 
                             
                    if( ($request->ANO+1) <= ($request->ANO_F-1) ){
                        $auxs->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                                    ->whereBetween('ANO', [$request->ANO+1, $request->ANO_F-1] );
                                    $auxs = $auxs->orderBy('ANO', 'ASC')->orderBy('MES', 'ASC')->get();
                                   
                                   
                    }
                    $fins->where('MUNICIPIO', 'like', "%$request->MUNICIPIO%")
                            ->where('ANO',  $request->ANO_F )
                            ->whereBetween('MES', ['1', $request->MES_F]);
                            $fins = $fins->orderBy('ANO', 'ASC')->orderBy('MES', 'ASC')->get();
                           
                          
            }
            else if($request->ANO > $request->ANO_F){
                $municipios = Municipio::orderBy('MUNICIPIO')->get();
                return view('relacionamento', compact('calculos', 'municipios', 'auxs', 'fins', 'name_municipio', 'mes_incial', 'mes_final', 'ano_incial', 'ano_final'));
            }
        }

        $calculos = $calculos->orderBy('MES', 'ASC')->orderBy('INDICA_MEDIA', 'ASC')->orderBy('ANO', 'ASC')->get();
        $municipios = Municipio::orderBy('MUNICIPIO')->get();



        $pdf = PDF::loadView('pdf', compact('calculos', 'municipios', 'auxs', 'fins', 'name_municipio', 'mes_incial', 'mes_final', 'ano_incial', 'ano_final'));
        return $pdf->setPaper('a4')->stream('hello_world.pdf');
        return redirect('/gerarTabela')->with('msg', 'vazou');
    }

   
}
