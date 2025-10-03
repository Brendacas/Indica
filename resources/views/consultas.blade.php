@extends('layouts.projeto')
@section('title', 'Consulta')

@section('content')
    <div class="org_filtros">
    <section>
        <h1>INDICA - Índice de Atividade Econômica Municipal</h1>


        <div class="filtros">
            <form action="{{route('consultas')}}" method="GET" class="form-filter">
            @csrf
                <div class="comp_filtro">
                    <p>Área reservada a consulta aos dados do projeto INDICA:</p>
                    <p>Contém 417 municípios baianos para a seleção.</p>
                    <label for="MUNICIPIO">Escolha seu Município:</label>
                    <!--<input type="text" name="MUNICIPIO" id="MUNICIPIO" required VALUE="{{$name_municipio}}">-->
                    <select class="municipio_id" name="MUNICIPIO" id="MUNICIPIO" required>
                        <option value="">Selecione um municipio</option>
                        @foreach( $municipios as $municipio )
                            <option value="{{$municipio->MUNICIPIO}}">{{$municipio->MUNICIPIO}}</option>
                        @endforeach
                    </select>
                    <p>Escolha o período de exibição:</p>

                    <div class="container_filtros">
                        <div class="alinhamento_filtros">
                            <label for="MES">Início:</label>
                            <select id="MES" name="MES" required>
                                <option value="{{$mes_incial}}">{{$mes_incial}}</option>
                                <option value="01">Janeiro</option>
                                <option value="02">Fevereiro</option>
                                <option value="03">Março</option>
                                <option value="04">Abril</option>
                                <option value="05">Maio</option>
                                <option value="06">Junho</option>
                                <option value="07">Julho</option>
                                <option value="08">Agosto</option>
                                <option value="09">Setembro</option>
                                <option value="10">Outubro</option>
                                <option value="11">Novembro</option>
                                <option value="12">Dezembro</option>
                            </select>
                            <select class="ANO" name="ANO" id="ANO">
                                @foreach( $anos as $ano )
                                    <option value="{{$ano->ANO}}">{{$ano->ANO}}</option>
                                @endforeach
                            </select>
                        <input type="text" name="" class="oculto">
                        </div>

                        <div class="alinhamento_filtros">
                            <label for="month">Fim:</label>
                                <select id="MES_F" name="MES_F" required>
                                    <option value="{{$mes_final}}" >{{$mes_final}}</option>
                                    <option value="01">Janeiro</option>
                                    <option value="02">Fevereiro</option>
                                    <option value="03">Março</option>
                                    <option value="04">Abril</option>
                                    <option value="05">Maio</option>
                                    <option value="06">Junho</option>
                                    <option value="07">Julho</option>
                                    <option value="08">Agosto</option>
                                    <option value="09">Setembro</option>
                                    <option value="10">Outubro</option>
                                    <option value="11">Novembro</option>
                                    <option value="12">Dezembro</option>
                            </select>
                            <select class="ANO_F" name="ANO_F" id="ANO_F">
                                @foreach( $anos as $ano )
                                    <option value="{{$ano->ANO}}">{{$ano->ANO}}</option>
                                @endforeach
                            </select>
                            <input type="text" name="" class="oculto">
                        </div>
                    </div>
                </div>
                <div class="input_filter">
                <label for="tipo">Escolha o desempenho: </label>
                    <select class="select_filter" name="tipo">
                        <option value="Nenhuma">Nenhuma Opção</option>
                        <option value="Melhor">Melhor desempenho</option>
                        <option value="Pior">Pior desempenho</option>
                    </select>
                </div>

                <div class="input_filter">
                    <button type="submit" name="" class="btn_filter">Pesquisar</button>
                </div>
            </form>
            <div class="org_tabela_filtro">
                <form action="{{route('gerarTabela')}}" method="GET">
                    @csrf
                    <div class="form-oculta">
                        <input type="text" name="MUNICIPIO" id="MUNICIPIO" @foreach ( $calculos as $calculo ) value="{{ $calculo->municipio->MUNICIPIO }}"@endforeach>
                        <input type="text" id="MES" name="MES" @foreach ( $calculos as $calculo ) value="{{$mes_incial}}"@endforeach>
                        <input type="text" id="ANO"  name="ANO" @foreach ( $calculos as $calculo ) value="{{$ano_incial}}"@endforeach>
                        <input type="text" id="MES_F" name="MES_F" @foreach ( $calculos as $calculo ) value="{{$mes_final}}"@endforeach>
                        <input type="text" id="ANO_F"  name="ANO_F" @foreach ( $calculos as $calculo ) value="{{$ano_final}}"@endforeach>
                    </div>
                    <div class="input_filter">
                        <button type="submit" name="" class="btn_filter">Gerar PDF</button>
                    </div>
                </form>
                <div class="distanciamento">
                    <button type="submit" name="" id="btn_grafico" class="btn_filter"><div class="btPlay" id="playButton">Gerar Gráfico</div></button>
                </div>
            </div>  
            </div>
    </section>


    <div class="control left play">
    <!-- btPause -->
    
</div>
    <div id="grafico" class="grafico">  
        <p><i>Meses</i><p>              
        <canvas id="myChart" width="200" height="50" ></canvas>
        <div class="canto"> 
            <p><i>INDICA</i><p>
        </div>
    </div>
        <div class='distante'>

        <div class="text-line">
            <h3>Município: {{ $name_municipio }}</h3>
            
        </div>
        <h3>Período de exibição: {{$ano_final}}</h3>

        <h5 class='color-font'>Resultados do ranking baiano.</h5>
        </div>

        <div>
            <table id="customTable" class="tabela_indica">
                <thead>
                    <tr>
                        <th>Ano</th>
                        <th>Mês</th>
                        <th>INDICA</th>
                        <th>Ranking*</th>
                        <th>Abertura Externa (SAE)</th>
                        <th>Ranking (SAE)*</th>
                        <th>Arrecadação Fiscal(SAF)</th>
                        <th>Ranking (SAF)*</th>
                        <th>Atividade Bancária (SAB)</th>
                        <th>Ranking (SAB)*</th>
                        <th>Mercado de Trabalho (SMT)</th>
                        <th>Ranking (SMT)*</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $fins as $fim)
                        <td>{{ $fim->ANO }}</td>
                        @if( $fim->MES == 1 )
                            <td>Janeiro</td>
                        @elseif( $fim->MES == 2 )
                            <td>Fevereiro</td>
                        @elseif( $fim->MES == 2 )
                            <td>Março</td>
                        @elseif( $fim->MES == 2 )
                            <td>Abril</td>
                        @elseif( $fim->MES == 2 )
                            <td>Maio</td>
                        @elseif( $fim->MES == 2 )
                            <td>Junho</td>
                        @elseif( $fim->MES == 2 )
                            <td>Julho</td>
                        @elseif( $fim->MES == 2 )
                            <td>Agosto</td>
                        @elseif( $fim->MES == 2 )
                            <td>Setembro</td>
                        @elseif( $fim->MES == 2 )
                            <td>Outubro</td>
                        @elseif( $fim->MES == 2 )
                            <td>Novembro</td>
                        @elseif( $fim->MES == 2 )
                            <td>Dezembro</td>
                        @endif
                        <td>{{ number_format($fim->INDICA_MEDIA, 4) }}</td>
                        <td>{{ $fim->RANK + 1 }}º</td>
                        <td>{{ number_format($fim->ABERTURA_RANK, 4) }}</td>
                        <td>{{ $fim->RANK_SAE + 1 }}º</td>
                        <td>{{ number_format($fim->ARRECADACAO_RANK, 4) }}</td>
                        <td>{{ $fim->RANK_SAF + 1 }}º</td>
                        <td>{{ number_format($fim->BANCARIA_RANK, 4) }}</td>
                        <td>{{ $fim->RANK_SAB + 1 }}º</td>
                        <td>{{ number_format($fim->EMPREGOS_RANK, 4) }}</td>
                        <td>{{ $fim->RANK_SMT + 1 }}º</td>
                        <tr class="collapse  @obj.id" white-space ="pre"></tr>
                        <tr></tr>
                    @endforeach
                    @foreach ( $auxs as $aux)
                        <td>{{ $aux->ANO }}</td>
                        @if( $aux->MES == 1 )
                            <td>Janeiro</td>
                        @elseif( $aux->MES == 2 )
                            <td>Fevereiro</td>
                        @elseif( $aux->MES == 3 )
                            <td>Março</td>
                        @elseif( $aux->MES == 4 )
                            <td>Abril</td>
                        @elseif( $aux->MES == 5 )
                            <td>Maio</td>
                        @elseif( $aux->MES == 6 )
                            <td>Junho</td>
                        @elseif( $aux->MES == 7 )
                            <td>Julho</td>
                        @elseif( $aux->MES == 8 )
                            <td>Agosto</td>
                        @elseif( $aux->MES == 9 )
                            <td>Setembro</td>
                        @elseif( $aux->MES == 10 )
                            <td>Outubro</td>
                        @elseif( $aux->MES == 11 )
                            <td>Novembro</td>
                        @elseif( $aux->MES == 12 )
                            <td>Dezembro</td>
                        @endif
                        <td>{{ number_format($aux->INDICA_MEDIA, 4) }}</td>
                        <td>{{ $aux->RANK + 1}}º</td>
                        <td>{{ number_format($aux->ABERTURA_RANK, 4) }}</td>
                        <td>{{ $aux->RANK_SAE + 1}}º</td>
                        <td>{{ number_format($aux->ARRECADACAO_RANK, 4) }}</td>
                        <td>{{ $aux->RANK_SAF + 1}}º</td>
                        <td>{{ number_format($aux->BANCARIA_RANK, 4) }}</td>
                        <td>{{ $aux->RANK_SAB + 1}}º</td>
                        <td>{{ number_format($aux->EMPREGOS_RANK, 4) }}</td>
                        <td>{{ $aux->RANK_SMT + 1}}º</td>
                        <tr class="collapse  @obj.id" white-space ="pre"></tr>
                        <tr></tr>
                    @endforeach
                    @foreach ( $calculos as $calculo )
                        <td>{{ $calculo->ANO }}</td>
                        @if( $calculo->MES == 1 )
                            <td>Janeiro</td>
                        @elseif( $calculo->MES == 2 )
                            <td>Fevereiro</td>
                        @elseif( $calculo->MES == 3 )
                            <td>Março</td>
                        @elseif( $calculo->MES == 4 )
                            <td>Abril</td>
                        @elseif( $calculo->MES == 5 )
                            <td>Maio</td>
                        @elseif( $calculo->MES == 6 )
                            <td>Junho</td>
                        @elseif( $calculo->MES == 7 )
                            <td>Julho</td>
                        @elseif( $calculo->MES == 8 )
                            <td>Agosto</td>
                        @elseif( $calculo->MES == 9 )
                            <td>Setembro</td>
                        @elseif( $calculo->MES == 10 )
                            <td>Outubro</td>
                        @elseif( $calculo->MES == 11 )
                            <td>Novembro</td>
                        @elseif( $calculo->MES == 12 )
                            <td>Dezembro</td>
                        @endif
                        <td>{{ number_format($calculo->INDICA_MEDIA, 4) }}</td>
                        <td>{{ $calculo->RANK + 1}}º</td>
                        <td>{{ number_format($calculo->ABERTURA_RANK, 4) }}</td>
                        <td>{{ $calculo->RANK_SAE + 1}}º</td>
                        <td>{{ number_format($calculo->ARRECADACAO_RANK, 4) }}</td>
                        <td>{{ $calculo->RANK_SAF + 1}}º</td>
                        <td>{{ number_format($calculo->BANCARIA_RANK, 4) }}</td>
                        <td>{{ $calculo->RANK_SAB + 1}}º</td>
                        <td>{{ number_format($calculo->EMPREGOS_RANK, 4) }}</td>
                        <td>{{ $calculo->RANK_SMT + 1}}º</td>
                        <tr class="collapse  @obj.id" white-space ="pre"></tr>
                        <tr></tr>
                    @endforeach
                </tbody>
            </table>
            <div class="campo_index">

            </div>
        </div>
    </div>
@endsection




@section('scripts')

<script>

    const fruits = ['Apple', 'Banana'];
    const ctx = document.getElementById('myChart').getContext('2d');
    const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [{{ implode(',', $mes) }} ],
        datasets: [{
            label: '',
            data: [ {{ implode(',', $indica ) }} ],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        indexAxis: 'y',
        plugins: {
            legend: {
                labels:{
                    boxWidth: 0
                } 
            }
        }
    }
    

});
</script>


 
@endsection

