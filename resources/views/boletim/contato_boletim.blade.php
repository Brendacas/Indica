@extends('layouts.boletim')
@section('title', 'Contato')

@section('content')
    <section id="contato" class="container_info">
    <div class="Projeto">
        <h3>Projeto Indica – Índice de Atividade Econômica Municipal </h3>
        <h3>Departamento de Ciências Econômicas, Pavilhão Pedro Calmon, 1º andar</h3>
    </div>

        <h2>Contato</h2>
        <ul class="contato-lista"> 
            <li>
                <a href="https://www.instagram.com/indica_uesc/" target="_blank" class="contato-item instagram">
                    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
                    <span class="contato-titulo">Instagram</span>
                    <span class="contato-info">@indica_uesc</span>
                </a>
            </li>

            <li>
                <a href="https://www.facebook.com/profile.php?id=100070853721265" target="_blank" class="contato-item facebook">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
                    <span class="contato-titulo">Facebook</span>
                    <span class="contato-info">Indica Uesc</span>
                </a>
            </li>

            <li>
                <a href="mailto:indica@uesc.com" class="contato-item email">
                    <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" alt="Email">
                    <span class="contato-titulo">Email</span>
                    <span class="contato-info">indica@uesc.br</span>
                </a>
            </li>

            <li>
                <a href="tel:+557336805215" class="contato-item telefone">
                    <img src="https://cdn-icons-png.flaticon.com/512/724/724664.png" alt="Telefone">
                    <span class="contato-titulo">Telefone</span>
                    <span class="contato-info">+55 73 3680-5215</span>
                </a>
            </li>
        </ul>
    </section>
@endsection
