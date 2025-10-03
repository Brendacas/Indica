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
            <h1>Boletim Trimestral</h1>
            <div class="org_boletins">
                <a href="/boletim_trimestral" class="btn_page_boletim"> Trimestral</a>
                <a href="/boletim_anual" class="btn_page_boletim btn_space"> Anual</a>
            </div>  
        </div>
        <div class="txt_informativo">
            <p>Área destinada a publicacão dos boletins, informe aqui os dados nescessários para a publicação como o trimestre, ano e o arquivo do boletim.</p>
        </div>
        
        <div class="container_boletim_trimestre">
        
            <form action="/uploadTrimestral" method="post" enctype="multipart/form-data">
                @csrf
                <div class="trimestre_ano">
                    <select name="trimestre" id="trimestre" class="select_boletim" placeholder="Trimestre">
                        <option value="" selected="selected" disabled hidden>Selecione o Trimestre</option>
                        <option value="1º Trimestre">1º Trimestre</option>
                        <option value="2º Trimestre">2º Trimestre</option>
                        <option value="3º Trimestre">3º Trimestre</option>
                        <option value="4º Trimestre">4º Trimestre</option>
                    </select>
                    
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