<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\BoletimAnual;
use App\Models\Boletim;
use App\Models\Solicitation;
use App\Models\User;


class UploadController extends Controller
{
    public function uploadTrimestral(Request $request) {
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
        return redirect('/lista_trimestral');
    }

    public function destroyTrimestral($id){
        Boletim::findorFail($id)->delete();
        return redirect('/lista_trimestral')->with('msg', 'vazou');
    }

    public function uploadAnual(Request $request) {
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
        return redirect('/lista_anual');
    }

    public function destroyAnual($id){
        Boletim::findorFail($id)->delete();
        return redirect('/lista_anual')->with('msg', 'vazou');
    }

    public function enviarSolicitacao(Request $request){
        $solicitacao_user = new Solicitation;
        $solicitacao_user->name = $request->name;
        $solicitacao_user->email = $request->email;
        $solicitacao_user->password = $request->password;
        $solicitacao_user->verificar = $request->verificar;
    
        $solicitacao_user->save();
        return redirect('/solicitacao_enviada')->with('msg', 'vazou');
    }

    public function solicitacao_enviada(){

        return view('auth.solicitacao_enviada');
    }

    
    public function destroySolicitacao($id){
        Solicitation::findorFail($id)->delete();
        return redirect('/gerenciar_contas')->with('msg', 'vazou');
    }

    public function editUser($id){
        
    }

    public function readerCsv() {
        $file = Reader::createFromPath('../storage/app/Arquivo_CSV/Indica.csv');
        dd($file);
    }
}
