<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <!--<meta name="viewport" conten="width-device-witdh, initial-sacale-1">-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title')</title>

        {{-- Estilos --}}
        <link rel="stylesheet" type="text/css" href="/assets/css/normalize.css">
        <link rel="stylesheet" type="text/css" href="/assets/css/styles.css">

        {{-- Icones --}}
        <script src="https://kit.fontawesome.com/3c9d026c2f.js" crossorigin="anonymous"></script>
    </head>

    <body>
        {{-- 001-HEADER --}}
        <header>
            <img src="/assets/img/banner/boletim.png" class="indica_banner" >
            {{-- 002-NAV --}}
            <nav class="nav-menu">
                <ul>
                    <li><a href="/boletim/indica">Apresentação</a></li>
                    <li><a href="/boletim/indica/corpo/editorial">Corpo Editorial</a></li>
                    <li><a href="/boletim/indica/contato" >Contato</a></li>
                    <li><a href="/boletim/indica/edicao/atual" >Edição Atual</a></li>
                    <li><a href="/boletim/indica/edicoes/anteriores" >Edições Anteriores</a></li>
                    <li><a href="/" >Projeto Indica</a></li>
                </ul>
            </nav>
        </header>


        {{-- 005-MAIN --}}
    
        <main class="main-boletim">
    <!--

            <a href="/assets/banner/amana.pdf" class="covid19"><img src="/assets/img/banner/Painel-InformativoINDICA_AMANA.png" class="banner_inicio"></a>
 -->
            @yield('content')
        </main>
       
        {{-- 002-FOOTER --}}
        <footer>
            <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por Brenda Castro da Silva e  Matheus S. Rodrigues em conjunto com INDICA/UESC.</p>
        </footer>
    </body>

</html>
