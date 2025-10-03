<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="/assets/css/normalize.css">
    <link rel="stylesheet" type="text/css" href="/assets/css/styles.css">



    <style>
        @page {
            margin: 100px 0;
        }

        body {
            margin 0px;
            padding 0px;
        }

        .header {
            position: fixed;
            top: -100px;
            left: 0;
            right: 0;

            width: 100%;
            text-align: center;

            color: white;
        }

        .header img{
            width: 100%;
            height: 15%;
        }

        .footer {
            position: fixed;

            bottom: -100px;
            left: 0;

            width: 100%;
            text-align: center;
            background: #2849A3;
            color: #ffffff;
        }

        .footer .page:after {
            content: counter(page);
        }


    
#customers, #customTable {
    font-family: Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
    max-width: 1000px;
}
#customers td, #customers th, #customTable td, #customTable th {
    border: 1px solid #b2c5fa;
    padding: 0px;
}

#customTable {
    text-align: center;
}

#customTable tr:nth-child(even){background-color: #f2f2f2;}
#customTable tr:hover {background-color: #b2c5fa;}
#customers tr:nth-child(even){background-color: #f2f2f2;}
#customers tr:hover {background-color: #b2c5fa;}
#customers th, #customTable th{
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: center;
    background-color: #2849a3;
    color: white;
}



        .centralizar{
            margin-top: 60px;
            width: 100%;
            text-align: center;
        }

</style>
</head>
<body>

    <div class="header">
        <img src="http://indica.uesc.br/assets/img/banner/banner-pdf.png" class="pdf-banner">
    </div>

    <div class="centralizar">
        <h1>{{ $name_municipio }}</h1>
    </div>
    <div class="footer">
        <h4>Disponível em: http://indica.uesc.br/consultas</h4>
    </div>
    
    <div class="content">

    <table id="customTable" class="tabela_indica">
        <thead>
            <tr>
                <th>Ano</th>
                <th>Mês</th>
                <th>INDICA</th>
                <th>Ranking (INDICA)</th>
                <th>Abertura Externa (SAE)</th>
                <th>Ranking (SAE)</th>
                <th>Arrecadação Fiscal(SAF)</th>
                <th>Ranking (SAF)</th>
                <th>Atividade Bancária (SAB)</th>
                <th>Ranking (SAB)</th>
                <th>Mercado de Trabalho (SMT)</th>
                <th>Ranking (SMT)</th>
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
                <td>{{$calculo->MES}}</td>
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
    </div>
</body>
</html>
