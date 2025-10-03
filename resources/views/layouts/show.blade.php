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
                <button id="btn_action_1"  class="btn_profile">{{ __('Alterar Informações') }} </button>
                <button id="btn_action_2"  class="btn_profile">{{ __('Alterar Senha') }}</button>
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
         <div class="container_boletim">
            <div class="header_boletim"> 
                @can('user')
                    <a href="/boletim_trimestral" class="btn_boletim op_1">Enviar Boletim Trimestral</a>
                    <a href="/enviar/arquivo_csv" class="btn_boletim">Enviar Boletim Anual</a>
                    <a href="/lista_trimestral" class="btn_boletim op_2">Boletins Disponíveis</a>
                @elseif ('admin')
                    <a href="/boletim_trimestral" class="btn_boletim op_1">Enviar Boletim Trimestral</a>
                    <a href="/boletim_anual" class="btn_boletim">Enviar dsadasda Anual</a>
                    <a href="/lista_trimestral" class="btn_boletim ">Boletins Disponíveis</a>
                    <a href="/gerenciar_contas" class="btn_boletim op_2">Gerenciar Contas</a>
                @endcan
            </div>
   
        <div class="container_dual">
            <div id="teste2" class="container_two">
                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                    <div >
                        @livewire('profile.update-password-form')
                    </div>

                    <x-jet-section-border />
                @endif
            </div>
            <div id="teste1" class="container_one">
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                    @livewire('profile.update-profile-information-form')

                    <x-jet-section-border />
                @endif
            </div>
         </div>     
    </div>
</div>

<footer>
    <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
</footer>


@endcan

