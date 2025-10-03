<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
       <!-- <meta name="viewport" conten="width-device-witdh, initial-sacale-1">-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title')</title>

        {{-- Estilos --}}

        <link rel="stylesheet" type="text/css" href="/assets/css/normalize.css">
        <link rel="stylesheet" type="text/css" href="/assets/css/styles.css">

        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
       
        <link rel="manifest" href="/site.webmanifest">
        {{-- Icones --}}
        <script src="https://kit.fontawesome.com/3c9d026c2f.js" crossorigin="anonymous"></script>

        <script src="/js/grafico.js" defer></script>
    </head>

    <body onload="myTable()">
        {{-- 001-HEADER --}}
        <header>
            <picture>
                <source media="(max-width: 450px)" srcset="/assets/img/banner/banner.png" class="indica_banner_min">
                <img src="/assets/img/banner/banner.png" class="indica_banner" alt="Projeto Indica">
                <img src="/assets/img/banner/banner-pdf.png" alt="Projeto Indica" class="desativado">
            </picture>

            {{-- 002-NAV --}}
            <nav class="nav-menu">
                <ul>
                    <li><a href="/">Projeto</a></li>
                    <li><a href="/metodologia">Metodologia</a></li>
                    <li><a href="/contato" >Contato</a></li>
                    <li><a href="/equipe" >Equipe</a></li>
                    <!-- <li><a href="/relacionamento" >Consultas</a></li> -->
                    <li><a href="https://app.powerbi.com/view?r=eyJrIjoiMzNiMGU1OTEtNWUwNS00NTAxLWE1YzAtY2FjOGVkZmFkOTE0IiwidCI6ImUzZGQwODM4LTQxZWItNGEyZi05ZTllLThhMjcwNjJmYzljMSJ9">Consultas</a></li>
                   <!-- <li><a href="/visao">Consultas</a></li> =-->
                    <li><a href="/boletim/indica" >Boletins</a></li>
                </ul>
            </nav>
        </header>

        {{-- 005-MAIN --}}
        <main>
        @yield('content')
        </main>

        {{-- 002-FOOTER --}}
        <footer>
            <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por Brenda Castro da Silva e  Matheus S. Rodrigues em conjunto com INDICA/UESC.</p>
        </footer>


        <script src="{{ asset('assets/js/chart.js')}}"></script>
        <script src="{{ asset('assets/js/grafico.js')}}"></script>
        <script src="{{ asset('assets/js/tabela.js')}}"></script>
        @yield('scripts')
        
    </body>
</html>
