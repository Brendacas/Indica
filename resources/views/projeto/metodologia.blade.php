@extends('layouts.projeto')
@section('title', 'Metodologia')

@section('content')
    <section id="metodologia" class="container_info">
        <h2>Metodologia de construção do índice</h2>
        <p>O INDICA é composto por quatro subíndices, calculados para cada município baiano:</p>

        <div class="container_group">
            <div class="subindice"> 
                <div class="title_subindice">
                    <h3>1. Subíndice de Abertura Externa (SAE)</h3>
                </div>
                <ul>
                    <li>Soma dos valores monetários das exportações e importações de produtos agropecuários, minerais e manufaturados.</li>
                    <li>(Dados coletados no Comex Stat, Ministério da Economia. Os valores são deflacionados, utilizando o Índice de Preços por Atacado - IPA)</li>
                </ul>
            </div>
            <div class="subindice"> 
                <div class="title_subindice">
                    <h3>2. Subíndice de Arrecadação Fiscal (SAF)</h3>
                </div>
                <ul>
                    <li>Soma do ICMS, IPVA; ITD; e as taxas municipais.</li>
                    <li>(Dados coletados no Portal da Secretaria da Fazenda do Estado da Bahia e deflacionados pelo Índice Geral de Preços - Disponibilidade Interna (IGP-DI) (ago. 1994 = 100).</li>
                </ul>
            </div>
            <div class="subindice"> 
                <div class="title_subindice">
                    <h3>3. Subíndice de Atividade Bancária (SAB)</h3>
                </div>
                <ul>
                    <li>Capta a atratividade dos municípios para a movimentação financeira, por meio de 6 grupos de rubricas.</li>
                    <li>(Os dados são obtidos por meio do Sistema de Estatística Bancária por Município - ESTBAM, disponibilizados pelo Banco Central do Brasil, e são deflacionados pelo Índice Geral de Preços do Mercado (IGP-M) (ago. 1994 = 100), da Fundação Getúlio Vargas (FGV), disponíveis no IPEAdata.</li>
                </ul>
            </div>
            <div class="subindice"> 
                <div class="title_subindice">
                    <h3>4. Subíndice de Mercado de Trabalho (SMT)</h3>
                </div>
                <ul>
                    <li>Capta o saldo de postos de emprego do setor agrícola e da pecuária, da indústria de extração, da indústria de transformação e do setor de serviços profissionais e pessoais.</li>
                    <li>(Os dados são obtidos no Cadastro Geral de Empregados e Desempregados (CAGED) e na Relação Anual de Informações Sociais (RAIS), disponibilizados pelo Ministério do Trabalho)</li>
                </ul>
            </div>
        </div>

        <p>O cálculo é realizado transformando-se os 4 subíndices em logaritmo, à medida que eles tendem a não possuir uma distribuição normal, pois possuem poucos municípios com valores muito altos e outros, muito baixos.</p>
        <p>Em seguida, realiza-se a normalização pelo valor máximo para cada subíndice, o que permite que cada subíndice adquira valores de 0 a 1, sendo que 1 é dado ao município que tem maior destaque na referida atividade econômica.</p>
        <p>O Indica é, então, o resultado do somatório de cada subíndice, conforme equação abaixo:</p>

        <div class="container_formula">
            <img src="/assets/img/formula/formula.jpg" class="img_formula" alt="Formula do indíce Indica">
        </div>

        <div class="container_centro">
            <div class="btn">
                <a href="/assets/boletins/tutorial/Tutorial_Metodologica_INDICA_Dez 2021.pdf" class="btn_tutorial" tabindex="-1"><h3>Acesse o tutorial</h3></a>
            </div>
        </div>

    </section>
@endsection