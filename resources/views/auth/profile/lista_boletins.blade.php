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
                    <img class="img_user_perfil" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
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
       
        <div class="org_func">
            <h2>Edições Trimestrais</h2>
            <div class="org_boletins">
                <button>Trimestral</button>
                <button>Anual</button>
            </div> 
        </div>
        
     
        <div style="overflow-x:auto;" class="tabela_teste">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Ano de Lançamento</th>
                    <th>Trimestre</th>
                    <th>Função</th>
                </tr>
                <tr>
                    @foreach($boletins as $boletim)   
                        
                        <td>{{ ++$i }}</td>
                        <td>{{ $boletim->year}} </td>
                        <td>{{ $boletim->trimestre }}</td>
                        <td>
                            <a href="#" class="btn">
                            <form action="/lista_boletins/{{ $boletim->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">DELETAR</button>
                            </form>
                        </td>  
                        <tr class="collapse  @obj.id" white-space ="pre">
                    @endforeach
                </tr>
            </table>
          
  
        </div>
        <div class="att_loc">
            <div class="index_page">
                {{ $boletins->links() }}
            </div>
        </div>
        <h2>Edições Anuais</h2>


        <div style="overflow-x:auto;" class="tabela_teste">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Ano de Lançamento</th>
                    <th>Função</th>
                </tr>
                <tr>
                    @foreach($boletinsA as $boletimA)   
                        
                        <td>{{ $boletimA->id}}</td>
                        <td>{{ $boletimA->year}} </td>
                        <td>
                            <a href="#" class="btn">
                            <form action="/lista_boletins/{{ $boletimA->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">DELETAR</button>
                            </form>
                        </td>  
                        <tr class="collapse  @obj.id" white-space ="pre">
                    @endforeach
                </tr>
            </table>
        </div>

    </div>
</div>

<footer>
    <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
</footer>

@endcan

