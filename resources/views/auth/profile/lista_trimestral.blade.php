<x-app-layout>

</x-app-layout>
@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else
    @extends('layouts.profile')
    @section('content')
    
    <div class="container_tables">
            
            <div id="table_trimestre" class="table_trimestre">
                <div class="org_func">
                    <h2>Edições Trimestrais</h2>
                    <div class="org_boletins">
                        <a href="/lista_trimestral" class="btn_page_boletim"> Trimestral</a>
                        <a href="/lista_anual" class="btn_page_boletim btn_space"> Anual</a>
                    </div> 
                </div>
                <div style="overflow-x:auto;" class="tabela_teste" >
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
                                    <form action="/lista_trimestral/{{ $boletim->id }}" method="POST">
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
            </div>
        </div>
    </div>
</div>



    @endsection
@endcan