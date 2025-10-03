<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BoletimAnual;
use App\Models\Boletim;

use Illuminate\Support\Facades\Storage;

class BoletimController extends Controller
{
    public function boletim(){
        return view('boletim.boletim_indica');
    }
    public function abc(){
        return view('boletim.abc');
    }
    public function corpo_editorial(){
        return view('boletim.corpo_editorial');
    }
    public function contato_boletim(){
        return view('boletim.contato_boletim');
    }
    public function edicao_atual(){
        $ultimo =  Boletim::where('trimestre', '<', 5)
                    ->latest('created_at')
                    ->first();
        return view('boletim.edicao_atual', ['ultimo' => $ultimo]);
    }
    public function edicoes_anteriores(){
        //$boletins = Boletim::all();

        $boletins = Boletim::where('trimestre', '<', 5)
                    ->orderBy('year', 'desc')
                    ->get();
        $boletinsA = Boletim::where('trimestre', '>', 4)
                    ->orderBy('year', 'desc')
                    ->get();

        //$boletinsA = Boletim::where('trimestre', '4')->get();
        return view('boletim.edicoes_anteriores', ['boletins' => $boletins], ['boletinsA' => $boletinsA]);
    }
    public function download_boletim($file) {
    	return response()->download(storage_path("app/public/boletim/trimestral/".$file));
    }
    public function download_anual($file) {
    	return response()->download(storage_path("app/public/boletim/anual/".$file));
    }

}
