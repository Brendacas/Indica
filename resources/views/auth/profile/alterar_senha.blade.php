<x-app-layout>

</x-app-layout>
@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else
    @extends('layouts.profile')
    @section('content')
    
    <div class="container_boletim_trimestre">
                <h1>Alterar Senha</h1>
                <div class="profile_senha">
                    <input type="password" class="input_password"  placeholder="Senha Anterior">
                    <input type="password" class="input_password"  placeholder="Nova Senha">
                    <input type="password" class="input_password"  placeholder="Repita Nova Senha">
                </div>
            
                <div class="footer_boletim">
                    <a href="/" class="btn_enviar">Enviar</a>
                </div>
            </div>
        </div>
    </div>


    @endsection
@endcan