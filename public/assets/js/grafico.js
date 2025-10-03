var btn_grafico = document.getElementById("btn_grafico");


btn_grafico.addEventListener("click", function() {
    var container = document.getElementById("grafico");
        
    if(  container.style.display == "block"){
        container.style.display = "none";
        const playButton = document.getElementById('playButton');
        playButton.innerHTML = 'Gerar Gráfico'
        console.log(1);
    }else{
        container.style.display = "block";
        playButton.innerHTML = 'Fechar Gráfico'
        console.log(2);
    }
});



