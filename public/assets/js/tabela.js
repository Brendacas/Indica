function myTable() {
    var btn_filter = document.getElementById("btn_filter");

    var container = document.getElementById("customers");
        container.style.display = "none";

    btn_filter.addEventListener("click", function() {
        var container = document.getElementById("tabela_indica");
            container.style.display = "block";
    });
}
