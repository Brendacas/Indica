<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset ="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Visão Geral</title>
        <link rel="stylesheet" type="text/css" href="/assets/css/normalize.css">
        <link rel="stylesheet" type="text/css" href="/assets/css/styles.css">
        <link rel="shortcut icon" href="http://127.0.0.1:8000/favicon.ico">
        <link rel="icon" type="image/png" href="http://127.0.0.1:8000/favicon.png">
        <link rel="manifest" href="/site.webmanifest">
        <script src="https://kit.fontawesome.com/3c9d026c2f.js" crossorigin="anonymous"></script>
        <script src="/js/grafico.js" defer=""></script>
   </head>

<body onload="myTable()">
    <header>
        <picture>
            <source class="indica_banner_min" media="(max-width: 450px)" srcset="/assets/img/banner/indica_banner_min.png">
            <img class="indica_banner" src="/assets/img/banner/indica_banner.png" alt="Projeto Indica">
    </picture>
    <nav class="nav-menu">
                <ul>
                    <li><a href="/">Projeto</a></li>
                    <li><a href="/metodologia">Metodologia</a></li>
                    <li><a href="/contato" >Contato</a></li>
                    <li><a href="/equipe" >Equipe</a></li>
                    <li><a href="/relacionamento" >Consultas</a></li>
                    <li><a href="/visao">Visão Geral</a></li>
                    <li><a href="/boletim/indica" >Boletins</a></li>
                </ul>
     </nav>
    </header>
    <main>
        <div class="org_filtros">
            <section>
                <h1>Consultas - INDICA</h1>
                <div class="filtros">
                    <form action="{{ route('visao') }}" method="GET" class="form-filter">
    

                <div class="indica-dashboard">

                    <iframe
                        title="indica"
                        width="1100"
                        height="541.25"
                        src="https://app.powerbi.com/view?r=eyJrIjoiMzNiMGU1OTEtNWUwNS00NTAxLWE1YzAtY2FjOGVkZmFkOTE0IiwidCI6ImUzZGQwODM4LTQxZWItNGEyZi05ZTllLThhMjcwNjJmYzljMSJ9" 
                        frameborder="0"
                        allowfullscreen="true"
                        sandbox="allow-scripts allow-same-origin allow-popups allow-forms"
                        >
                    </iframe>

                 </div>
        </div>
        <footer>
        <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por Matheus S. Rodrigues em conjunto com INDICA/UESC.</p>
        </footer>
        <script src="http://127.0.0.1:8000/assets/js/chart.js"></script>
        <script src="http://127.0.0.1:8000/assets/js/grafico.js"></script>
        <script src="http://127.0.0.1:8000/assets/js/tabela.js"></script>
       
                   
</body>






