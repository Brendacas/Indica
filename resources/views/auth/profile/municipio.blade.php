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
            <h1>Municipio</h1>
            
        </div>
        <div class="txt_informativo">
            <p>Área destinada a envio do arquivo contendo as informações municipais baianas.</p>
        </div>
        
        <div class="container_boletim_trimestre">
        
            <form action="/enviar/municipio" method="post" enctype="multipart/form-data">
                @csrf
                <div class="footer_boletim">
                    <input type="file" id="file" name="file" class="btn_upload" accept =".csv">
                    <input type="submit" class="btn_enviar" value="Enviar">
                </div>
            </form>
        </div>
        </div>
        </div>
   
    @endsection
@endcan