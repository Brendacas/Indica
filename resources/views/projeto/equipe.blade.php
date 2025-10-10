@extends('layouts.projeto')
@section('title', 'Equipe')

@section('content')
    <section id="equipe" class="container_info">
        <h2>Equipe</h2>

        <body>
            <div class="equipe">
                <div class="tabs">
                    <div class="tab active" onclick="showTab('ficha')">Ficha Técnica</div>
                    <div class="tab" onclick="showTab('colaboradores')">Egressos do Projeto</div>
                </div>

                <div id="ficha" class="content active">
                    <details>
                        <summary class="btn_retratil">
                            <h3>Coordernação do Projeto</h3>
                        </summary>
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/carlos.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Carlos Eduardo Ribeiro Santos Bertani (DCEC / UESC):</b> Professor Assistente no Departamento
                                    de Ciências Econômicas da Universidade Estadual de Santa Cruz. Doutorando em Economia
                                    pela Escola de Economia e Gestão (EEG) da Universidade do Minho (UMinho) e Faculdade de
                                    Economia da Universidade de Coimbra (FEUC). Economista pela Universidade Estadual de
                                    Feira de Santana (UEFS). Mestre pelo Programa de Pós-Graduação em Cultura, Memória e
                                    Desenvolvimento Regional (com ênfase na análise de Políticas Públicas e Desenvolvimento
                                    Regional) da Universidade do Estado da Bahia (PPGCMDR/UNEB).
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/1519235832088241" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/gustavo.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Gustavo Joaquim Lisboa (DCEC / UESC) :</b>Professor adjunto no Departamento de
                                    Ciências Econômicas da Universidade Estadual de Santa Cruz. Economista e Mestre em
                                    Desenvolvimento Regional e Meio Ambiente pela UESC. É Doutor em Ciências, Políticas
                                    Públicas, Estratégias e Desenvolvimento pela Universidade Federal do Rio de Janeiro -
                                    UFRJ.
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/1519235832088241" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </details>
                    <details>
                        <summary class="btn_retratil">
                            <h3>Docentes</h3>
                        </summary>
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/andrea.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Andréa da Silva Gomes (DCEC / UESC):</b> Professora plena do Departamento de Ciências
                                    Econômicas da Universidade Estadual de Santa Cruz. Economista pela Universidade Santa
                                    Úrsula, Mestre em Economia pela Universidade Federal da Bahia (UFBA). Doutora em
                                    Desenvolvimento Rural pelo Instituto Nacional Agronômico Paris-Grignon, França.
                                </p>
                                <div class="btn_lattes">
                                    <a href=" http://lattes.cnpq.br/8998580012215576" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/helga.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Helga Dulce Bispo Passos (DCEC / UESC e CORECON-BA):</b> Professora adjunta do
                                    Departamento de Ciências Econômicas da Universidade Estadual de Santa Cruz, Economista
                                    pela UESC, Mestre e Doutora em Desenvolvimento Regional e Meio Ambiente (PRODEMA/UESC).
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/1519235832088241" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/marta.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Marta Magda Dornelles (DCET / UESC):</b> Professora adjunta do Departamento de
                                    Engenharias e Computação da Universidade Estadual de Santa Cruz. Graduada em Ciência da
                                    Computação pela Universidade Federal do Espírito Santo, Mestre em Informática pela
                                    Universidade Federal do Espírito Santo e Doutora em Ciência da Computação pela
                                    Universidade de São Paulo.
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/0053869533760582" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/monica.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Mônica de Moura Pires (DCEC / UESC):</b> Professora plena do Departamento de Ciências
                                    Econômicas da Universidade Estadual de Santa Cruz. Graduada em Administração pela
                                    Universidade Estadual do Sudoeste da Bahia (UESB), Mestre e Doutora em Economia Rural
                                    pela Universidade Federal de Viçosa, Pós-doutorado em Economia Urbana e Regional pela
                                    Universidad de Oviedo, Espanha.
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/6157255488660799" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/Luciene.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Luciene Maria Torquato Cerqueira Batista (DCEX / UESC): </b> Professora substituta do Departamento de Ciências Exatas
                                     da Universidade Estadual de Santa Cruz. Economista e Mestre em Economia Regional e Políticas Públicas pela UESC. 
                                     É Doutora em Estatística pela Universidade Federal de Pernambuco - UFPE.
                                </p>
                                <div class="btn_lattes">
                                    <a href="https://buscatextual.cnpq.br/buscatextual/visualizacv.do;jsessionid=D48CF94757C3BC051A1E5AA34746A9AC.buscatextual_0" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/ticiana.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Ticiana Grecco Zanon Moura (DLA / UESC): </b> Professora adjunta do Departamento de
                                    Letras e Artes da Universidade Estadual de Santa Cruz. Bacharel em Relações
                                    Internacionais pela Universidade Estácio de Sá (Rio de Janeiro). Mestre em Economia
                                    Aplicada pela Universidade Federal de Pernambuco (UFPE). Doutora em Economia no programa
                                    Instrumentos de Análise Econômica na Universidade de Oviedo, Espanha.
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/5689126365589113" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </details>
                    <details>
                        <summary class="btn_retratil">
                            <h3>Servidora Técnica</h3>
                        </summary>
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/suzana.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Suzana Santos dos Reis(PERPP / UESC): </b> Economista (DCEC), Especialista em
                                    Planejamento de Cidades (PPGCidades) e Mestranda em Economia Regional e Políticas
                                    Públicas (PERPP) pela Universidade Estadual de Santa Cruz.
                                </p>
                                <div class="btn_lattes">
                                    <a href="http://lattes.cnpq.br/7648691774638952" class="btn_lattes">
                                        <h3>Veja o Lattes</h3>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </details>
                    <details>
                        <summary class="btn_retratil">
                            <h3>Bolsistas</h3>
                        </summary>
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/Brenda.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Brenda Castro da Silva (COLCIC / UESC):</b> Discente do curso de Ciência da Computação da Universidade Estadual de Santa Cruz. É membro da equipe de Robótica (DEC/UESC).</p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/isabelle.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Isabelle Silva Andrade (COLECO/ UESC)</b> Discente do curso de Ciências Econômicas da Universidade Estadual de Santa Cruz. </p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/PedroSergio.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Pedro Sérgio Martins Lima (COLCIC / UESC):</b> Discente do curso de Ciência da Computação da Universidade Estadual de Santa Cruz. É membro da equipe de Robótica (DEC/UESC).</p>
                            </div>
                        </div>
                        
                        <div class="container_profile">
                            <div class="img_profile">
                                <img src="/assets/img/profile/Victor.png" class="profile">
                            </div>
                            <div class="info_profile">
                                <p><b>Victor Vieira Arruda (COLECO/ UESC):</b> Discente do curso de Ciências Econômicas da Universidade Estadual de Santa Cruz. </p>

                            </div>
                        </div>

                    </details>
                </div>

                <div id="colaboradores" class="content">
                    <details>
                        <summary class="btn_retratil">
                            <h3>Discentes</h3>
                        </summary>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Bruna Souza Santos (Ciências Econômicas / UESC) : 2024  </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Brunna Santos Fernandes (Ciências Econômicas / UESC) : 2023 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Gabriel Santos de Souza (Ciências Econômicas / UESC) : 2018 - 2019 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>José Neto de Almeida Vasconcelos (Ciências Econômicas / UESC) :  2022 - 2023  </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Lais de Matos Pereira (Ciências Econômicas / UESC) : 2024 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Larissa Moreira Souza (Ciências Econômicas / UESC) : 2021 </b></p>
                            </div>
                        </div>

                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Luca Sacramento de Oliveira (Ciência da Computação / UESC) :  2018 - 2021 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Matheus Santos Rodrigues (Ciência da Computação / UESC) :  2021 - 2022 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Naelton Moreira dos Santos Filho (Ciência da Computação / UESC) :  2018 - 2019 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Pedro Vilanova da Silva Cedro Mira (Ciências Econômicas / UESC) : 2021 - 2022 </b></p> 
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Raquel Oliveira da Silva (Ciências Econômicas / UESC) : 2020 - 2022 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Reinaldo Coutinho Junior (Ciências Econômicas / UESC) : 2019 - 2022 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Thama Santana Pereira Campos (Ciências Econômicas / UESC) : 2022 - 2023 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Victor Souza dos Santos (Ciências Econômicas / UESC) :  2018 - 2019 </b></p>
                            </div>
                        </div>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Vitória Cristina Santos Miranda (Ciências Econômicas / UESC) :  2018 - 2023 </b></p>
                            </div>
                        </div>
                    </details>
                    <details>
                        <summary class="btn_retratil">
                            <h3>Servidores</h3>
                        </summary>
                        <div class="container_profile">
                            <div class="info_profile">
                                <p><b>Sandra Lima Borges :  2022 - 2024 </b></p>
                            </div>
                        </div>
                    </details>
                </div>
            </div>
        </body>
        <script>
            function showTab(tabId) {
                document.querySelectorAll('.content').forEach(c => c.classList.remove('active'));
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.getElementById(tabId).classList.add('active');
                document.querySelector(`[onclick="showTab('${tabId}')"]`).classList.add('active');
            }
        </script>

    </section>
@endsection