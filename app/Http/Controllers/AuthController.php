<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boletim;
use App\Models\Solicitation;
use App\Models\User;
use App\Models\CSV;
use Spatie\QueryBuilder\QueryBuilder;



class AuthController extends Controller
{
    
    public function solicitacao(){
        return view('auth.solicitacao');
    }

    public function gerenciar_contas(){
        $solicitation = Solicitation::where('verificar', '==', 0)
                                ->orderBy('id')
                                ->paginate(7);
        return view('auth.gerenciar_contas',  ['solicitation' => $solicitation])
            ->with('i');
    }

    public function gerenciar_contas_cadastradas(){
        $users = User::simplePaginate(7);
                    
        return view('auth.gerenciar_contas_cadastradas',  ['users' => $users])
            ->with('i');
    }
     
    public function lista_anual(){
        $boletinsA = Boletim::where('trimestre', '>', 4)
                    ->orderBy('year', 'desc')
                    ->paginate(7);      
        return view('auth.profile.lista_anual',  ['boletinsA' => $boletinsA])
            ->with('i');;
    }

    public function lista_trimestral(){      
        $boletins = Boletim::where('trimestre', '<', 5)
                    ->orderBy('year', 'desc')
                    ->simplePaginate(7);
            
        return view('auth.profile.lista_trimestral', ['boletins' => $boletins])
            ->with('i');;
    }

    public function lista_csv(){      
        $arquivos_csv = CSV::all();
        return view('auth.profile.lista_arquivos_csv', ['arquivos_csv' => $arquivos_csv]);
    }

    public function boletim_anual(){
        return view('auth.profile.boletim_anual');
    }  

    public function boletim_trimestral(){
        return view('auth.profile.boletim_trimestral');
    }
 
    public function alterar_senha(){
        return view('auth.profile.alterar_senha');
    }  
    
    public function store(Request $request) {
        $boletim = new Boletim;
        $boletim->trimestre = $request->trimestre;
        $boletim->year = $request->year;

        if($request->hasFile('pdf') && $request->file('pdf')->isValid()){
            $requestPdf = $request->pdf;
            $extension = $requestPdf->extension();
            $pdfName = md5($requestPdf->getClientOriginalName() . strtotime("now") . "." . $extension);
            $requestPdf->move(public_path('boletins'), $pdfName);
            $boletim->pdf = $pdfName;
        }
        $boletim->save();
        return redirect('/lista_boletins');
    }

    public function aprovar_conta(Request $request){
       $user = new User;
       $user->name = $request->name;
       $user->email = $request->email;
       $user->password = $request->password;
        $user->save();
    }

    public function destroySolicitacao($id){
        Solicitation::findorFail($id)->delete();
        return redirect('/gerenciar_contas')->with('msg', 'vazou');
    }

  
}
/*
public function store(Request $request){
    $boletim new Boletim;
    $boletim->year = $request->year;
    $boletim->trimestre = $request->trimestre;
    $boletim->boletim_trimestral = $request->boletim_trimestral;

    $boletim->save();
    return redirect('/');
}*/