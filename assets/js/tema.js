const raiz = document.documentElement;
const temaSalvo = localStorage.getItem("tema");
const btnImg = document.getElementById("img-troca");
const btnTroca = document.getElementById("btn-troca");
if(!temaSalvo){
    localStorage.setItem("tema", "escuro");
}
if(temaSalvo == "claro"){
    raiz.setAttribute("data-tema", "claro");
    btnImg.setAttribute("src", `${BASE_URL}/assets/imgs/dark_mode.png`)
}

function toggleImagem(){
    if(raiz.getAttribute("data-tema") == "claro"){
        btnImg.setAttribute("src",  `${BASE_URL}/assets/imgs/dark_mode.png`)
    }else{
        btnImg.setAttribute("src", `${BASE_URL}/assets/imgs/light_mode.png`);
    }
}

function toggleTema(){
    if(raiz.getAttribute("data-tema") == "claro"){
        raiz.removeAttribute("data-tema");
        localStorage.setItem("tema", "escuro");
    }else{
        raiz.setAttribute("data-tema", "claro");
        localStorage.setItem("tema", "claro");
    }
    toggleImagem();
}
btnTroca.addEventListener("click", toggleTema);