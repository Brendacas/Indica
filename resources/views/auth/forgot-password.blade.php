<x-guest-layout>

</x-guest-layout>
<div class="container_login">
        <div class="container_red_registro">
            <div class="container_info_registro">
                <div class="container_text">
                   <h1>Retorne ao</h1>
                    <h1>Login</h1>
                    <h5>Clique no botão para</h5>
                    <h5>retornar a página</h5>    
                    <h5>anterior.</h5>   
                </div>
                <a href="/login" class="btn_red_registro">Voltar</a>
            </div>
        </div>
        <div class="container_auth">
            <!--<img src="/assets/img/Vector.png" class="img_bahia">-->
            <div class="container_auth_info"> 
                <h1>Acesse sua Conta</h1>
                <form method="POST" action="{{ route('password.email') }}" class="container_auth_info">
                    @csrf
                        <input id="email" type="email"  class="input_auth" name="email"  placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <div class="teste1"></div>

                        <button type="submit" class="btn_login">
                            {{ __('Enviar') }}
                        </button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
    </footer>