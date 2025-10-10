@extends('layouts.boletim')
@section('title', 'Edicão Anteriores')

@section('content')


@php
    $boletinsMensais = [
        // Adicione o ano como chave e os meses como um array de objetos
        2025 => [
            ['mes_ano' => 'Maio - 2025', 'edicao' => 'v.8, n.137, mai.2025', 'data_publicacao' => 'Publicado em set.2025', 'url_drive' => 'https://drive.google.com/file/d/1oo9qKM0b15OlFpIXwWjPFW-JbR6UujbY/view?usp=sharing'],
            ['mes_ano' => 'Abril - 2025','edicao' => 'v.8, n.136, abr.2025', 'data_publicacao' => 'Publicado em set.2025', 'url_drive' => 'https://drive.google.com/file/d/126PYB2zh60wnQGYSD5X5pKoZBasrrDMw/view?usp=sharing'],
            ['mes_ano' => 'Março - 2025', 'edicao' => 'v.8, n.135, mar.2025', 'data_publicacao' => 'Publicado em ago.2025','url_drive' => 'https://drive.google.com/file/d/1ZSaciV-fd98SnXnVNEb0_rMIM3ObuiWe/view?usp=sharing'],
            ['mes_ano' => 'Fevereiro 2025','edicao' => 'v.8, n.134, fev.2025', 'data_publicacao' => 'Publicado em jul.2025', 'url_drive' => 'https://drive.google.com/file/d/1Zsy-M1tn2NO-LekgO64MEhowVDUMnT9M/view?usp=sharing'],
            ['mes_ano' => 'Janeiro 2025', 'edicao' => 'v.8, n.133, jan.2025 ', 'data_publicacao' => 'Publicado em jul.2025','url_drive' => 'https://drive.google.com/file/d/1L70z9y0ktJANKkMud8RWpc4GN5CB5tid/view?usp=sharing'],
        ],
        2024 => [
            ['mes_ano' => 'Dezembro 2024','edicao' => 'v.7, n.132, dez.2024', 'data_publicacao' => 'Publicado em jun.2025', 'url_drive' => 'https://drive.google.com/file/d/1sy2N3uWTxXNsC2-Yip6G8efmvYjFbCn9/view?usp=sharing'],
            ['mes_ano' => 'Novembro 2024','edicao' => 'v.7, n.131, nov.2024', 'data_publicacao' => 'Publicado em jun.2025', 'url_drive' => 'https://drive.google.com/file/d/1GzX-rbBPxJdzS1N-FjKMaD88e7tl1ZmB/view?usp=sharing'],
            ['mes_ano' => 'Outubro 2024', 'edicao' => 'v.7, n.130, out.2024', 'data_publicacao' => 'Publicado em jun.2025','url_drive' => 'https://drive.google.com/file/d/1_djsPgEjpKUUTHZ4u4sfAoEcwHn-Dnqr/view?usp=sharing'],
            ['mes_ano' => 'Setembro 2024','edicao' => 'v.7, n.129, set.2024', 'data_publicacao' => 'Publicado em jun.2025', 'url_drive' => 'https://drive.google.com/file/d/1pk4bMY5xRvpmPH_zorIDC10LgDCyhtUB/view?usp=sharing'],
            ['mes_ano' => 'Agosto - 2024','edicao' => 'v.7, n.128, ago.2024', 'data_publicacao' => 'Publicado em jun.2025', 'url_drive' => 'https://drive.google.com/file/d/1Fz71_CDud6nmSRwUeomHEc-tlRmyQS1j/view?usp=sharing'],
            ['mes_ano' => 'Julho - 2024', 'edicao' => 'v.7, n.127, jul.2024', 'data_publicacao' => 'Publicado em jun.2025','url_drive' => 'https://drive.google.com/file/d/1mlOsYmk8Zt9sEUNtS0_udmAwTxAUhZE5/view?usp=sharing'],
            ['mes_ano' => 'Junho - 2024', 'edicao' => 'v.7, n.126, jun.2024', 'data_publicacao' => 'Publicado em mai.2025','url_drive' => 'https://drive.google.com/file/d/1NBTJORvTwQvF1Rv9jvSd2h7375LvCZUo/view?usp=sharing'],
            ['mes_ano' => 'Maio - 2024','edicao' => 'v.7, n.125, mai.2024', 'data_publicacao' => 'Publicado em mai.2025', 'url_drive' => 'https://drive.google.com/file/d/1QKWSYuV7Wj_L9YFdkxz3J-zFRrkIgfR3/view?usp=sharing'],
            ['mes_ano' => 'Abril - 2024','edicao' => 'v.7, n.124, abr.2024', 'data_publicacao' => 'Publicado em mai.2025', 'url_drive' => 'https://drive.google.com/file/d/1cMlZEo3MHlhXMh9ir6ZLjdWnEfztHxyC/view?usp=sharing'],
            ['mes_ano' => 'Março - 2024', 'edicao' => 'v.7, n.123, mar.2024', 'data_publicacao' => 'Publicado em mai.2025','url_drive' => 'https://drive.google.com/file/d/1OX-VS3C_VJ0c1ekfPouWJMVeOWfSZ1J8/view?usp=sharing'],
            ['mes_ano' => 'Fevereiro - 2024','edicao' => 'v.7, n.122, fev.2024', 'data_publicacao' => 'Publicado em mai/2025', 'url_drive' => 'https://drive.google.com/file/d/1hc7_f7_rtfh4-Bs7Fwg4GGHHTuDqhVvl/view?usp=sharing'],
            ['mes_ano' => 'Janeiro - 2024', 'edicao' => 'v.7, n.121, jan.2024', 'data_publicacao' => 'Publicado em mai.2025','url_drive' => 'https://drive.google.com/file/d/1rUd0s0HrF5n57FdgNW4-tvBXciiNe2e_/view?usp=sharing'],
        ],
        2023 => [
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2022 =>[
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2021 =>[
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2020 => [
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2019 =>[
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2018 => [
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2017 => [
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2016 => [
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2015 => [
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
        2014 =>[
            ['mes_ano' => 'Em Atualização', 'edicao' => '', 'data_publicacao' => '','url_drive' => null],
        ],
    ];

@endphp



<section id="edicoes_anteriores" class="container_info">
    <h2>Edições Mensais</h2>
    <div class="new_container">
        
        {{-- Loop externo: Itera sobre cada ano (ex: 2025, 2024).  --}}
        @foreach($boletinsMensais as $ano => $meses)
        <div class="year_item">
            {{-- Botão Retrátil com o Ano --}}
            <button class="btn btn_boletim_ano" onclick="toggleBoletins(this)">
                Ano: {{ $ano }}
            </button>

            {{-- Conteúdo Oculto (os boletins do ano) --}}
            <div class="boletins oculto">
                
                {{-- Loop interno : Itera sobre os boletins do ano atual ($meses) --}}
                @foreach($meses as $boletim)
                    <div class="org_down_boletim">
                        
                        <p>
                            <strong>{{ $boletim['mes_ano'] }}</strong><br>
                            {{ $boletim['edicao'] }}<br>
                            {{ $boletim['data_publicacao'] }}
                        </p>
                         {{-- Botão só aparece se houver URL --}}
                        @if(!empty($boletim['url_drive']))
                            <a href="{{ $boletim['url_drive'] }}" target="_blank" class="btn btn_boletim">
                                Abrir Boletim
                            </a>
                        @endif
                    </div>
                @endforeach

            </div>
        </div>
        @endforeach

    </div>
<!--
    <h2>Edições Trimestrais</h2>
    <div class="new_container">
        <div class="year_item">
            <button class="btn btn_boletim_ano" onclick="toggleBoletins(this)">
            Ano: {{ $ano }}
        </button>
            <div class="boletins oculto">
                @foreach($boletins as $boletim)
                    <div class="org_down_boletim">
                        <p>{{ $boletim->year }} - {{ $boletim->trimestre }}</p>
                        <a href="/boletins/{{ $boletim->pdf }}" class="btn btn_boletim">Abrir Boletim</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

     <h2>Edições Anuais</h2>
    <div class="new_container">
        @foreach($boletinsA as $boletimA)
            <div class="year_item">
                <button class="btn btn_boletim_ano" onclick="toggleBoletins(this)">Ano: {{ $boletimA->year }}</button>
                <div class="boletins oculto">
                    <div class="org_down_boletim">
                        <img src="/assets/img/outros/Boletim.png" class="boletim_group">
                        <p>{{ $boletimA->year }}</p>
                        <a href="/boletins/{{ $boletimA->pdf }}" class="btn btn_boletim">Abrir Boletim</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
-->
</section>





<script>
    function toggleBoletins(button) {
        let boletins = button.nextElementSibling;

        if (boletins.style.display === "none" || boletins.style.display === "") {
            boletins.style.display = "flex"; // Exibe os boletins
        } else {
            boletins.style.display = "none"; // Oculta os boletins
        }
    }
</script>


<!--
    <section id="edicoes_anteriores" class="container_info">
    <h2>Edições Trimestrais</h2>
    <div class="new_container">
        @foreach($boletins as $boletim)
            <div class="org_down_boletim">
                <img src="/assets/img/outros/Boletim.png" class="boletim_group">
                <p>{{ $boletim->year }} - {{ $boletim->trimestre }}</p>
                <a href="/boletins/{{ $boletim->pdf }}" class="btn btn_boletim">Baixar Boletim</a>
            </div>
        @endforeach
    </div>
        <h2>Edições Anuais</h2>
    <div class="new_container">
        @foreach($boletinsA as $boletimA)
            <div class="org_down_boletim">
                <img src="/assets/img/outros/Boletim.png" class="boletim_group">
                <p>{{ $boletimA->year }}</p>
                <a href="/boletins/{{ $boletimA->pdf }}" class="btn btn_boletim">Baixar Boletim</a>
            </div>
        @endforeach
    </div>
-->
    

    <!--
    <div class="container_space">
            <h2>Edições Trimestrais</h2>
            <details>
                <summary class="btn_retratil"><h3>2020</h3></summary>
                <div class="container_trimestre">
                    <div class="container_boletins">
                        <img src="/assets/boletins/img_boletim/2020_1.png" class="boletim_group">
                        <a href="{{ URL('/download_boletins/Boletim Indica_marco_2020.pdf')}}" class="btn btn_boletim">Baixar Boletim</a>
                    </div>
                    <div class="container_boletins">
                        <img src="/assets/boletins/img_boletim/2020_2.png" class="boletim_group">
                        <a href="{{ URL('/download_boletins/Boletim Indica_junho_2020.pdf')}}" class="btn btn_boletim">Baixar Boletim</a>
                    </div>
                    <div class="container_boletins">
                        <img src="/assets/boletins/img_boletim/2020_3.png" class="boletim_group">
                        <a href="{{ URL('/download_boletins/Boletim Indica_setembro_2020.pdf')}}" class="btn btn_boletim">Baixar Boletim</a>
                    </div>
                    <div class="container_boletins">
                        <img src="/assets/boletins/img_boletim/2020_4.png" class="boletim_group">
                        <a href="{{ URL('/download_boletins/Boletim Indica_dezembro_2020.pdf')}}" class="btn btn_boletim">Baixar Boletim</a>
                    </div>
                </div>
            </details>
        </div>
        <div class="container_space">
                <h2>Edições Anuais</h2>
                <details>
                    <summary class="btn_retratil"><h3>2014</h3></summary>
                    <div class="container_trimestre">
                        <div class="container_boletins">
                            <img src="/assets/boletins/img_boletim/2014.png" class="boletim_group">
                            <a href="/" class="btn btn_boletim">Baixar Boletim</a>
                        </div>
                    </div>
                </details>
            </div>
        </div>

    </section>-->
    <!--<div class="container_boletins">
        <img src="/assets/boletins/img_boletim/2020_4.png" class="boletim_group">
    </div>-->
@endsection