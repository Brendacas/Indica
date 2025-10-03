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
                    <p> Aqui você poderá escolher dois tipos de consultas. </p>
            
                    <label for="Consultas">Escolha o tipo de consulta: </label>
                    <select class="select_filter" name="tipo_CONSULTA">
                        <option value="Consulta_1">Consulta 1</option>
                        <option value="Consulta_2">Consulta 2</option>
                    </select>
                    <div class="input_filter">
                    <button type="submit" name="" class="btn_filter">Ir</button>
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

