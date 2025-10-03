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
            <h1>Boletim Anual</h1>
            <div class="org_boletins">
                <a href="/boletim_trimestral" class="btn_page_boletim"> Trimestral</a>
                <a href="/boletim_anual" class="btn_page_boletim btn_space"> Anual</a>
            </div>  
        </div>
        <div class="txt_informativo">
            <p>Área destinada a publicacão dos boletins, informe aqui os dados nescessários para a publicação como o ano e o arquivo do boletim.</p>
        </div>
        
        <div class="container_boletim_trimestre">

        <form action="/uploadAnual" method="post" enctype="multipart/form-data">
            @csrf
         
            <div class="trimestre_ano">
                <input class="some" name="trimestre" id="trimestre" value="5 º Trimestre">
                <div class="container_ano">
                    <?php
                        echo '<select id="year" class="select_boletim_ano" name="year" data-component="date">';
                        for($year=date('Y'); $year>=2010; $year--){
                            echo '<option value="'.$year.'">'.$year.'</option>';
                        }
                    ?>                        
                    <textarea class="text_area_block" name="description" id="description"></textarea>
                </div>
            </div>
       
    
            <div class="footer_boletim">
                <input type="file" id="pdf" name="pdf" class="btn_upload" accept =".pdf">
                <input type="submit" class="btn_enviar" value="Enviar">
            </div>
        </form>
        
        </div>
        </div>
        </div>
    @endsection
@endcan