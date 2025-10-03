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
            <h1>Lista de Arquivos</h1>
            <div class="org_boletins">
                <a href="/enviar/arquivo_csv" class="btn_page_boletim"> Enviar CSV</a>
                <a href="/lista_csv" class="btn_page_boletim btn_space"> Listar CSV</a>
            </div>  
        </div>
        @if(session('mensagem'))
            <div class="alert alert-success">
                <p>{{session('mensagem')}}</p>
            </div>
        @endif
        <div style="overflow-x:auto;" class="tabela_teste">
            <table class="vamo">
                <tr>
                    <th>ID</th>
                    <th>MES</th>
                    <th>ANO</th>
                    <th>Funções</th>
                </tr>
                <tr>
                    @foreach($arquivos_csv as $arquivo_csv)   
                        
                        <td>{{ $arquivo_csv->id}} </td>
                        <td>
                            @switch($arquivo_csv->mes)
                                @case(1)<span>Janeiro</span>@break
                                @case(2)<span>Fevereiro</span>@break
                                @case(3)<span>Março</span>@break
                                @case(4)<span>Abril</span>@break
                                @case(5)<span>Maio</span>@break
                                @case(6)<span>Junho</span>@break
                                @case(7)<span>Julho</span>@break
                                @case(8)<span>Agosto</span>@break
                                @case(9)<span>Setembro</span>@break
                                @case(10)<span>Outubro</span>@break
                                @case(11)<span>Novembro</span>@break
                                @case(12)<span>Dezembro</span>@break
                                @default
                                    <span>Something went wrong, please try again</span>
                            @endswitch
                        </td>
                        <td>{{ $arquivo_csv->ano }}</td>
                        <td>
                            <div class="org_func_csv">
                                <form action="/enviar/arquivo_csv/{{ $arquivo_csv->id }}" method="POST" onSubmit="if(!confirm('Realmente deseja enviar esses dados?')){return false;}">
                                    @csrf
                                    <button type="submit">ENVIAR</button>
                                </form>
                                
                                <form action="/lista_csv/{{ $arquivo_csv->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">DELETAR</button>
                                </form>
                            </div>
                        </td>  
                        <tr class="collapse  @obj.id" white-space ="pre">
                    @endforeach
                </tr>
            </table>
            </div> 
        </div>
        </div>
    @endsection
@endcan