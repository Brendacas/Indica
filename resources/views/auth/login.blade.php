<x-guest-layout>

</x-guest-layout>
<div class="container_login">
        <div class="container_red_registro">
            <div class="container_info_registro">
                <div class="container_text">
                    <h1>Bem-Vindo</h1>
                    <h5>Crie sua conta agora </h5>
                    <h5>mesmo.</h5>    
                </div>
                <a href="/solicitacao" class="btn_red_registro">Cadastrar</a>
            </div>
        </div>
        <div class="container_auth">
            <!--<img src="/assets/img/Vector.png" class="img_bahia">-->
            <div class="container_auth_info"> 
                <h1>Acesse sua Conta</h1>
                <form method="POST" action="{{ route('login') }}" class="container_auth_info">
                    @csrf
                        <input id="email" type="email"  class="input_auth" name="email"  placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <div class="teste1"></div>

                        <input id="password" type="password"  class="input_auth" name="password" placeholder="Senha" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                
                        @if (Route::has('password.request'))
                            <a class="forgout_password" href="{{ route('password.request') }}">
                                {{ __('esqueceu a senha?') }}
                            </a>
                        @endif

                        <button type="submit" class="btn_login">
                            {{ __('Login') }}
                        </button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
    </footer>