<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Municipio;
use App\Models\Calculo;

use PDF;

class PdfController extends Controller
{
    public function createPdf() {

        $municipio = Municipio::all();
     //   dd($municipio);

        $pdf = PDF::loadView('pdf', compact('municipio'));

        return $pdf->setPaper('a4')->stream('consultas.pdf');
    }
}
