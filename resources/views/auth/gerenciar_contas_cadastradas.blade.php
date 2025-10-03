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
            <div id="table_anual" class="table_anual">
                <div class="org_func">
                    <h2>Contas Cadastradas</h2>
                    <div class="org_boletins">
                        <a href="/gerenciar_contas" class="btn_page_boletim"> Solicitações</a>
                        <a href="/gerenciar_contas_cadastradas" class="btn_page_boletim btn_space">Cadastrados</a>
                    </div>   
                </div>


                <div style="overflow-x:auto;" class="tabela_teste">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>email</th>
                            <th>Função</th>
                        </tr>
                        <tr>
                        @foreach($users as $user)   
                            <td>{{ ++$i }}</td>
                            <td>{{ $user->name}} </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <a href="#" class="btn">
                                    <form action="/gerenciar_contas_cadastradas/{{ $user->id}}" method="POST">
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
            <div class="att_loc">
                <div class="index_page">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="js/hide.js"></script>


    @endsection
@endcan