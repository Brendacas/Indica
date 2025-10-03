<x-app-layout>

</x-app-layout>
@can('waiting')
    @extends('layouts.wainting')
    @section('content')


    @endsection
@elseif('admin')
    @extends('layouts.profile')
    @section('content')



<div class="container_tables">
    <div id="table_anual" class="table_anual">
        <div class="org_func">
            <h2>Solicitações</h2>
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
        @foreach($solicitation as $soli)

                <td>{{ ++$i }}</td>
                <td>{{ $soli->name}} </td>
                <td>{{ $soli->email }}</td>
                <td>
                    <div class="org_account">
                        <form action="/gerenciar_contas_aprove/{{ $soli->id }}" method="POST">
                            @csrf
                            <input id="name" type="text" class="some" name="name"  placeholder="Nome" value="{{ $soli->name }}" required autocomplete="name" autofocus>
                            <input id="email" type="email" class="some" name="email"  placeholder="Email" value="{{ $soli->email }}" required autocomplete="email">
                            <input id="password" type="password" class="some" name="password"   placeholder="Senha" value="{{ $soli->password }}" required autocomplete="new-password">
                            <input id="confirm-password" type="password" class="some" name="confirm-password"  value="{{ $soli->password }}" placeholder="Confirmar Senha" required autocomplete="new-password">

                            <button type="submit">ACEITAR</button>
                        </form>

                        <a href="#" class="btn">
                        <form action="/gerenciar_contas/{{ $soli->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">RECUSAR</button>
                        </form>
                    </div>
                    <a href="#" class="btn">
                </td>
                <tr class="collapse  @obj.id" white-space ="pre">
                @endforeach
                    </tr>
            </table>
        </div>
    </div>
    <div class="att_loc">
        <div class="index_page">
            {{ $solicitation->links() }}
        </div>
    </div>



<script type="text/javascript" src="js/hide.js"></script>


    @endsection
@endcan
