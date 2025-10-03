var btn_action_1 = document.getElementById("btn_action_1");
var btn_action_2 = document.getElementById("btn_action_2");

btn_action_1.addEventListener("click", function() {
    var container = document.getElementById("teste1");
    var container2 = document.getElementById("teste2");
        container.style.display = "block";
        container2.style.display = "none";
});

btn_action_2.addEventListener("click", function() {
    var container = document.getElementById("teste1");
    var container2 = document.getElementById("teste2");
        container.style.display = "none";
        container2.style.display = "block";
        console.log("1");
});


