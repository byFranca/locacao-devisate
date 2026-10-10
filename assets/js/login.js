const campoSenha = document.getElementById("senha");
const botaoOlho = document.getElementById("ver-senha");

botaoOlho.addEventListener("click", function () {
    if (campoSenha.type === "password") {
        campoSenha.type = "text";
        botaoOlho.setAttribute("aria-label", "Esconder senha");
    } else {
        campoSenha.type = "password";
        botaoOlho.setAttribute("aria-label", "Mostrar senha");
    }
});