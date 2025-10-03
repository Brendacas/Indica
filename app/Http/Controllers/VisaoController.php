<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response; 

class VisaoController extends Controller
{public function visao(): Response
    {
        // Lê o conteúdo da view Visao geral
        $conteudo = file_get_contents(resource_path('views/visao.blade.php'));
    
        // Retorna o conteúdo da view como uma resposta
        return response($conteudo, 200);
    }
}
