const modalPromocao = document.getElementById("modal-promocao");
const modalExcluir = document.getElementById("modal-excluir-promocao");

const form = document.getElementById("form-promocao");
const tituloModal = document.getElementById("modal-promocao-titulo");
const botaoSalvar = document.getElementById("botao-salvar-promocao");

const campoId = document.getElementById("campo-id-promocao");
const campoEquipamento = document.getElementById("campo-equipamento");
const campoPreco = document.getElementById("campo-preco");
const campoInicio = document.getElementById("campo-inicio");
const campoFim = document.getElementById("campo-fim");
const campoAtivo = document.getElementById("campo-ativo");
const dicaPreco = document.getElementById("dica-preco-normal");

function abrir(modal) {
    modal.classList.add("ativo");
    modal.setAttribute("aria-hidden", "false");
}

function fechar(modal) {
    modal.classList.remove("ativo");
    modal.setAttribute("aria-hidden", "true");
}

function atualizarDicaPreco() {
    const opcao = campoEquipamento.selectedOptions[0];
    const preco = opcao ? parseFloat(opcao.dataset.preco) : NaN;

    dicaPreco.textContent = isNaN(preco)
        ? "Selecione um equipamento para ver o preço normal."
        : "Preço normal: R$ " + preco.toFixed(2).replace(".", ",") + " por dia";
}

campoEquipamento.addEventListener("change", atualizarDicaPreco);

/*nova*/

document.getElementById("abrir-modal-promocao").addEventListener("click", () => {
    form.reset();
    form.action = form.dataset.actionAdicionar;
    campoId.value = "";
    campoAtivo.checked = true;
    tituloModal.textContent = "Nova promoção";
    botaoSalvar.textContent = "Cadastrar promoção";
    atualizarDicaPreco();
    abrir(modalPromocao);
});

/*Editar*/

document.querySelectorAll(".botao-editar-promocao").forEach((botao) => {
    botao.addEventListener("click", () => {
        form.action = form.dataset.actionEditar;
        campoId.value = botao.dataset.id;
        campoEquipamento.value = botao.dataset.equipamento;
        campoPreco.value = botao.dataset.preco;
        campoInicio.value = botao.dataset.inicio;
        campoFim.value = botao.dataset.fim;
        campoAtivo.checked = botao.dataset.ativo === "1";
        tituloModal.textContent = "Editar promoção";
        botaoSalvar.textContent = "Salvar alterações";
        atualizarDicaPreco();
        abrir(modalPromocao);
    });
});

/*Excluir promoção*/

document.querySelectorAll(".botao-excluir-promocao").forEach((botao) => {
    botao.addEventListener("click", () => {
        document.getElementById("excluir-promocao-id").value = botao.dataset.id;
        document.getElementById("excluir-promocao-nome").textContent = botao.dataset.nome;
        abrir(modalExcluir);
    });
});

/*Fechar modais*/

["fechar-modal-promocao", "cancelar-modal-promocao"].forEach((id) => {
    document.getElementById(id).addEventListener("click", () => fechar(modalPromocao));
});

["fechar-modal-excluir", "cancelar-modal-excluir"].forEach((id) => {
    document.getElementById(id).addEventListener("click", () => fechar(modalExcluir));
});

[modalPromocao, modalExcluir].forEach((modal) => {
    modal.addEventListener("click", (e) => {
        if (e.target === modal) fechar(modal);
    });
});

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        fechar(modalPromocao);
        fechar(modalExcluir);
    }
});

/*Data final nunca antes da inicial*/

campoInicio.addEventListener("change", () => {
    campoFim.min = campoInicio.value;
});

/*Filtro por situação + busca por produto */

const busca = document.getElementById("busca-promocao");
const cards = document.querySelectorAll(".promocao-card");
const vazio = document.getElementById("promocoes-vazio");
const botoesFiltro = document.querySelectorAll(".filtro-promocao");

const mensagensVazio = {
    ativa: "Nenhuma promoção em vigor no momento.",
    agendada: "Nenhuma promoção agendada.",
    expirada: "Nenhuma promoção encerrada.",
    inativa: "Nenhuma promoção desativada.",
    todas: "Nenhuma promoção cadastrada.",
};

let filtroAtual = "ativa"; // padrão: só as em vigor

function aplicarFiltros() {
    const termo = busca.value.trim().toLowerCase();
    let visiveis = 0;

    cards.forEach((card) => {
        const bateEstado = filtroAtual === "todas" || card.dataset.estado === filtroAtual;
        const bateBusca = card.dataset.produto.includes(termo);
        const mostrar = bateEstado && bateBusca;

        card.hidden = !mostrar;
        if (mostrar) visiveis++;
    });

    vazio.textContent = termo !== ""
        ? "Nenhuma promoção encontrada nesse filtro."
        : mensagensVazio[filtroAtual];
    vazio.style.display = visiveis === 0 ? "block" : "none";
}

botoesFiltro.forEach((botao) => {
    botao.addEventListener("click", () => {
        filtroAtual = botao.dataset.filtro;

        botoesFiltro.forEach((b) => {
            const ativo = b === botao;
            b.classList.toggle("ativo", ativo);
            b.setAttribute("aria-pressed", ativo ? "true" : "false");
        });

        aplicarFiltros();
    });
});

busca.addEventListener("input", aplicarFiltros);

aplicarFiltros();