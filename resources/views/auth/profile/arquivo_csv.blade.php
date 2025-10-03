<x-app-layout>

</x-app-layout>
@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else
    @extends('layouts.profile')
    @section('content')
    <div class="org_func">
            <h1>Enviar Arquivo CSV</h1>
            <div class="org_boletins">
                <a href="/enviar/arquivo_csv" class="btn_page_boletim"> Enviar CSV</a>
                <a href="/lista_csv" class="btn_page_boletim btn_space"> Listar CSV</a>
            </div>  
        </div>
        <div class="txt_informativo">
            <p>Área destinada ao envio dos arquivos de dados dos indices  que compõe o INDICA, para disponibilização a consulta no site.</p>
            <p>O formato do arquivo csv deve serguir o padrão abaixo por linha: </p>
            <p>Código do município com 7 dígitos; abertura; arrecadação; bancária; empregos; indica; mês; ano</p>
        </div>
        
        <div class="container_boletim_trimestre">
        
            <form action="/uploadCSV" method="post" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="footer_boletim">
                    <input type="file" id="csv" name="csv" class="btn_upload" accept =".csv">
                    <button type="submit" class="btn_enviar" >Enviar</button>
                </div>
            </form>
        </div>
        </div>
        </div>
   
    @endsection
@endcan