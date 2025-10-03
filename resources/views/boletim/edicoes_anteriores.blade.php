@extends('layouts.boletim')
@section('title', 'Edicão Anteriores')

@section('content')


@php
    $boletinsMensais = [
        // Adicione o ano como chave e os meses como um array de objetos
        2025 => [
            ['mes_ano' => 'Maio - 2025', 'url_drive' => 'https://drive.google.com/file/d/1w3pEwWa37DHBt5c05Js9-2kqXfIx9IWn/view?usp=sharing'],
            ['mes_ano' => 'Abril - 2025', 'url_drive' => 'https://drive.google.com/file/d/1CRX_uf7-Rt8W_f5OxAkNuFFuw3Ro7Uv7/view?usp=sharing '],
            ['mes_ano' => 'Março - 2025', 'url_drive' => 'https://drive.google.com/file/d/1o9ZgP7G4lRr1pG-mV1RVy_PLoX0vQJzX/view?usp=sharing '],
            ['mes_ano' => 'Fevereiro 2025', 'url_drive' => 'https://drive.google.com/file/d/15A-j3UZA8HZzldJnYf84MJDVYTLvt8-D/view?usp=sharing '],
            ['mes_ano' => 'Janeiro 2025', 'url_drive' => 'https://drive.google.com/file/d/1j5P2tuuhdciHC--gFl0x13DKB13wsB6r/view?usp=sharing '],
        ],
        2024 => [
            ['mes_ano' => 'Dezembro 2024', 'url_drive' => 'https://drive.google.com/file/d/1PNjbem1SdZZHo465jD47Vduf8uuGZwrU/view?usp=sharing'],
            ['mes_ano' => 'Novembro 2024', 'url_drive' => 'https://drive.google.com/file/d/1W6INn6epuOwUEA2xA-0WYDUFxID8d0JN/view?usp=sharing'],
            ['mes_ano' => 'Outubro 2024', 'url_drive' => 'https://drive.google.com/file/d/1nvpxUXbWVtY6ZzQKK9O3Hohlwk4MAxZP/view?usp=sharing'],
            ['mes_ano' => 'Setembro 2024', 'url_drive' => 'https://drive.google.com/file/d/1KwmfwTiXaYsJl2RD1R3W1u2UimNxpKPM/view?usp=sharing'],
            ['mes_ano' => 'Agosto - 2024', 'url_drive' => 'https://drive.google.com/file/d/1EwBiIjvWCZ1IJrAP-XR-c-ienf-UtL22/view?usp=sharing'],
            ['mes_ano' => 'Julho - 2024', 'url_drive' => 'https://drive.google.com/file/d/1rDOdC6z5yRe6lASMAspGb83BwFSVYEWW/view?usp=sharing'],
            ['mes_ano' => 'Junho - 2024', 'url_drive' => 'https://drive.google.com/file/d/13lqYPJKnfnfQrZbrKBVciYPnbp5UJUWS/view?usp=sharing'],
            ['mes_ano' => 'Maio - 2024', 'url_drive' => 'https://drive.google.com/file/d/1LRPpn3eQRQhkKRUpvArlurtUFZ1HEw9u/view?usp=sharing'],
            ['mes_ano' => 'Abril - 2024', 'url_drive' => 'https://drive.google.com/file/d/1JV7a4zYwCaNcXug052VsFHjwb5dBCo-k/view?usp=sharing '],
            ['mes_ano' => 'Março - 2024', 'url_drive' => 'https://drive.google.com/file/d/1ww4Zb64vl4lkWJNiL1DauCyx2jjz357_/view?usp=sharing '],
            ['mes_ano' => 'Fevereiro - 2024', 'url_drive' => 'https://drive.google.com/file/d/1CAl-LHkdp9SdiZ3Lqm5U8vmw5FLUJycz/view?usp=sharing'],
            ['mes_ano' => 'Janeiro - 2024', 'url_drive' => 'https://drive.google.com/file/d/1kM1lVUJihvikc-_qrJv4P0BYv6rJMInQ/view?usp=sharing'],
        ],
    ];
@endphp

<section id="edicoes_anteriores" class="container_info">
   <h2>Edições Mensais</h2>
    <div class="new_container">
        
        {{-- Loop externo: Itera sobre cada ano (ex: 2025, 2024) --}}
        @foreach($boletinsMensais as $ano => $meses)
            <div class="year_item">
                {{-- Botão Retrátil com o Ano --}}
                <button class="btn btn_boletim_ano" onclick="toggleBoletins(this)">Ano: {{ $ano }}</button>
                
                {{-- Conteúdo Oculto (os boletins do ano) --}}
                <div class="boletins oculto">
                    
                    {{-- Loop interno: Itera sobre os boletins daquele ano --}}
                    @foreach($meses as $boletim)
                        <div class="org_down_boletim">
                            <img src="/assets/img/outros/Boletim.png" class="boletim_group">
                            {{-- Nome do Mês/Ano --}}
                            <p>{{ $boletim['mes_ano'] }}</p>
                            {{-- Link do Drive --}}
                            <a href="{{ $boletim['url_drive'] }}" target="_blank" class="btn btn_boletim">Baixar Boletim</a>
                        </div>
                    @endforeach
                    
                </div>
            </div>
        @endforeach

    </div>

    <h2>Edições Trimestrais</h2>
    <div class="new_container">
        <div class="year_item">
            <button class="btn btn_boletim_ano" onclick="toggleBoletins(this)">Ano: {{ $boletins[0]->year }}</button>
            <div class="boletins oculto">
                @foreach($boletins as $boletim)
                    <div class="org_down_boletim">
                        <img src="/assets/img/outros/Boletim.png" class="boletim_group">
                        <p>{{ $boletim->year }} - {{ $boletim->trimestre }}</p>
                        <a href="/boletins/{{ $boletim->pdf }}" class="btn btn_boletim">Baixar Boletim</a>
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
                        <a href="/boletins/{{ $boletimA->pdf }}" class="btn btn_boletim">Baixar Boletim</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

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