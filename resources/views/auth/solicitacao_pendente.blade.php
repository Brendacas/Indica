<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">

        @livewireStyles

        <!-- Scripts -->
        <script src="{{ mix('js/app.js') }}" defer></script>
        <script src="/js/script.js" defer></script>
    </head>
    <body class="font-sans antialiased">
        <x-jet-banner />

        @can('waiting')
    <div class="container_login">
        <div class="container_red_registro">
            <div class="container_info_registro">
                <div class="container_text">
                    <h1>Retorne ao<br>Login</h1>
                    <h5>Clique no botão para</h5>
                    <h5>retornar a página.</h5> 
                    <h5>anterior</h5> 
                </div>
        
                <div class="container_btn">
                    <form method="POST" action="{{ route('logout') }}" >
                        @csrf
                        <x-jet-dropdown-link href="{{ route('logout') }}" class="btn_red_registro"
                                    onclick="event.preventDefault();
                                        this.closest('form').submit();">
                            {{ __('Voltar') }}
                        </x-jet-dropdown-link>
                    </form>
                </div>
            </div>
        </div>
        <div class="container_solicitation">
            <div class="container_message">
               <p>Solicitação de cadastro enviada, aguarde o período de análise.</p>
            </div>  
        </div>
    </div>

    <footer>
        <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
    </footer>

        @stack('modals')

        @livewireScripts
        @endcan
    </body>

</html>
