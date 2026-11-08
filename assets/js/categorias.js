const busca = document.getElementById("busca-categoria");
const cards = document.querySelectorAll(".categoria-card");
const vazio = document.getElementById("categorias-vazio");

busca.addEventListener("input", () => {

    const termo = busca.value.trim().toLowerCase();

    let visiveis = 0;

    cards.forEach(card => {

        const bate = card.textContent
            .toLowerCase()
            .includes(termo);

        card.style.display = bate ? "" : "none";

        if (bate) {
            visiveis++;
        }

    });
    vazio.style.display = visiveis ? "none" : "block";
});


const modal = document.getElementById("modal-categoria");

const abrirModal = document.getElementById(
    "abrir-modal-categoria"
);

const fecharModal = document.getElementById(
    "fechar-modal-categoria"
);

const cancelarModal = document.getElementById(
    "cancelar-modal-categoria"
);


function abrirModalCategoria() {

    modal.classList.add("ativo");

    modal.setAttribute("aria-hidden", "false");

}


function fecharModalCategoria() {

    modal.classList.remove("ativo");

    modal.setAttribute("aria-hidden", "true");

}


abrirModal.addEventListener(
    "click",
    abrirModalCategoria
);

fecharModal.addEventListener(
    "click",
    fecharModalCategoria
);

cancelarModal.addEventListener(
    "click",
    fecharModalCategoria
);


modal.addEventListener("click", event => {

    if (event.target === modal) {
        fecharModalCategoria();
    }

});



document.addEventListener("keydown", event => {

    if (event.key === "Escape") {
        fecharModalCategoria();
    }

});


const descricao =
    document.getElementById("descricao-categoria");

const contador =
    document.getElementById("contador-descricao");


descricao.addEventListener("input", () => {

    contador.textContent =
        descricao.value.length;

});

vazio.style.display = cards.length > 0 ? "none" : "block";