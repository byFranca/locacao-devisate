const campoSenha = document.getElementById("senha");
const botaoOlho = document.getElementById("ver-senha");
const imgOlho = document.getElementById("img-olho");

botaoOlho.addEventListener("click", function () {
    if (campoSenha.type === "password") {
        campoSenha.type = "text";
        botaoOlho.setAttribute("aria-label", "Esconder senha");
    } else {
        campoSenha.type = "password";
        botaoOlho.setAttribute("aria-label", "Mostrar senha");
    }

    if (imgOlho.getAttribute("src") == "../assets/imgs/visibility_off.png") {
        imgOlho.setAttribute("src", "../assets/imgs/visibility_on.png");
    } else {
        imgOlho.setAttribute("src", "../assets/imgs/visibility_off.png");
    }
});