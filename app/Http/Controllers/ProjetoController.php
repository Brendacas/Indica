<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index(){
        return view('projeto.index');
    }
    public function metodologia(){
        return view('projeto.metodologia');
    }
    public function contato(){
        return view('projeto.contato');
    }
    public function equipe(){
        return view('projeto.equipe');
    }
    public function visao(){
        return view('projeto.visao');
    }
}
