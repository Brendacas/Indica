<x-app-layout>

</x-app-layout>
@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else

<div class="container_profile">
    <div class="container_info_profile">
        <div class="container_info_user"> 
            
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div class="img_profile">
                    <img class="rounded-full h-20 w-20 object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                </div>
            @endif
         
            <label>{{ Auth::user()->name }} </label>
            <div class="line"> </div>
            <a  href="{{ route('profile.show') }}" class="btn_profile"> {{ __('Alterar Informações') }}</a>
            <a  href="{{ route('profile.show') }}" class="btn_profile"> {{ __('Alterar Senha') }}</a>
        
            <div class="container_btn">
                <form method="POST" action="{{ route('logout') }}" >
                    @csrf
                    <x-jet-dropdown-link href="{{ route('logout') }}" class="btn_profile"
                                onclick="event.preventDefault();
                                    this.closest('form').submit();">
                        {{ __('Sair') }}
                    </x-jet-dropdown-link>
                </form>
            </div>
        </div>
    </div>

    <div class="container_boletim">
        <div class="header_boletim"> 
            @can('user')
                <a href="/boletim_trimestral" class="btn_boletim op_1">Enviar Boletim Trimestral</a>
                <a href="/boletim_anual" class="btn_boletim">Enviar Boletim Anual</a>
                <a href="/lista_trimestral" class="btn_boletim op_2">Boletins Disponíveis</a>
            @elseif ('admin')
                <a href="/boletim_trimestral" class="btn_boletim op_1">Enviar Boletim Trimestral</a>
                <a href="/boletim_anual" class="btn_boletim">Enviar Boletim Anual</a>
                <a href="/lista_trimestral" class="btn_boletim ">Boletins Disponíveis</a>
                <a href="/gerenciar_contas" class="btn_boletim op_2">Gerenciar Contas</a>
            @endcan
        </div>
        <div class="main_txt">
            <h1>Bem-Vindo</h1>
            <p>Está página foi desenvolvida exclusivamenta para publicações dos boletins de atividade econômicas dos municípios baianos, tenha cuidado com os arquivos que serão enviados, boa experiência.</p>
        </div>

        <div class="img_marca">
            <div class="logo_page">
            </div>
        </div>
    </div>
</div>

<footer>
    <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
</footer>

@endcan

