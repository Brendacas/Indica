<x-app-layout>

</x-app-layout>
@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else
    @extends('layouts.profile')
    @section('content')

    <div class="main_txt">
        <h1>Bem-Vindo</h1>
        <p>Está página foi desenvolvida exclusivamenta para publicações dos boletins de atividade econômicas dos municípios baianos, tenha cuidado com os arquivos que serão enviados, boa experiência.</p>
    </div>

    <div class="img_marca">
        <div class="logo_page"></div>
    </div>
    </div>
    </div>




    @endsection
@endcan