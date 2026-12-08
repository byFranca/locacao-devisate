const CLASSE_ABERTO = "ativo";

const busca = document.getElementById("busca-manutencao");
const filtros = document.querySelectorAll(".filtro-promocao");
const cards = document.querySelectorAll(".manutencao-card");
const vazio = document.getElementById("manutencoes-vazio");

let filtroAtual = "EM_ANDAMENTO";

/*filtro*/

function atualizarLista() {
    const termo = busca.value.trim().toLowerCase();
    let visiveis = 0;

    cards.forEach((card) => {
        const bateStatus = filtroAtual === "todas" || card.dataset.estado === filtroAtual;
        const bateBusca = card.dataset.produto.includes(termo);

        card.hidden = !(bateStatus && bateBusca);

        if (!card.hidden) visiveis++;
    });

    vazio.style.display = visiveis === 0 ? "block" : "none";
}

filtros.forEach((botao) => {
    botao.addEventListener("click", () => {
        filtroAtual = botao.dataset.filtro;

        filtros.forEach((b) => {
            b.classList.toggle("ativo", b === botao);
            b.setAttribute("aria-pressed", b === botao);
        });

        atualizarLista();
    });
});

busca.addEventListener("input", atualizarLista);
atualizarLista();

/*Modais*/

function abrirModal(id) {
    const modal = document.getElementById(id);
    modal.classList.add(CLASSE_ABERTO);
    modal.setAttribute("aria-hidden", "false");
    return modal;
}

function fecharModal(modal) {
    modal.classList.remove(CLASSE_ABERTO);
    modal.setAttribute("aria-hidden", "true");
}

document.getElementById("abrir-modal-manutencao")
    .addEventListener("click", () => abrirModal("modal-manutencao"));

// Botões "Concluir" e "Cancelar"
[["botao-concluir", "modal-concluir"], ["botao-cancelar", "modal-cancelar"]].forEach(([classe, id]) => {
    document.querySelectorAll("." + classe).forEach((botao) => {
        botao.addEventListener("click", () => {
            const modal = abrirModal(id);
            modal.querySelector(".modal-id").value = botao.dataset.id;
            modal.querySelector(".modal-nome").textContent = botao.dataset.nome;
        });
    });
});

document.querySelectorAll(".modal-overlay").forEach((modal) => {
    modal.addEventListener("click", (evento) => {
        if (evento.target === modal || evento.target.closest("[data-fechar]")) {
            fecharModal(modal);
        }
    });
});

document.addEventListener("keydown", (evento) => {
    if (evento.key === "Escape") {
        document.querySelectorAll(".modal-overlay").forEach(fecharModal);
    }
});
