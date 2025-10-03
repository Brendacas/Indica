<x-guest-layout>

</x-guest-layout>


<div class="container_login">
    <div class="container_cadastro">
        <!--<img src="/assets/img/Vector.png" class="img_bahia">-->
        <div class="container_auth_registro"> 
            <h1>Crie sua Conta</h1>
            <form method="POST" action="/solicitacao_pendente"  class="container_auth_registro">
                @csrf
                    <input id="name" type="text" class="input_auth" name="name"  placeholder="Nome" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
  
                    <input id="email" type="email" class="input_auth" name="email"  placeholder="Email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
        
                    <input id="password" type="password" class="input_auth" name="password"   placeholder="Senha" required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                    <input id="password-confirm" type="password" class="input_auth" name="password_confirmation"  placeholder="Confirmar Senha" required autocomplete="new-password">
                  
                    <input class="some" name="verificar" id="verificar" value="0">

                    <button type="submit" class="btn_registrar">
                        {{ __('Registrar') }}
                    </button>
                     
            </form>
            <!--<a href="/" class="btn_retornar">Voltar</a>-->
        </div>
    </div>
</div>



<footer>
    <p>Copyright ©. Todos os direitos reservados. | Desenvolvido por INDICA/UESC.</p>
</footer>
 