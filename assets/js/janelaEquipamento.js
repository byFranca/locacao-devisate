const modal = document.getElementById("modalEquipamento");
const campoId = document.getElementById("idEquipamento");
const campoNome = document.getElementById("nomeEquipamento");
const campoPrecoDia = document.getElementById("precoDia");
const campoAtivo = document.getElementById("ativo");
const avisoPreco = document.getElementById("avisoPreco");
const campoTotal = document.getElementById("total");
const campoCategoria = document.getElementById("categoria");
const campoDisponiveis = document.getElementById("disponiveis");
const btnFechar = document.getElementById("fecharModal");
const campoCancelar = document.getElementById("cancelarModal");

const botoesEditar = document.querySelectorAll(".botao-editar-perfil");

function atualizarAvisos() {
    const dia = parseFloat(campoPrecoDia.value);

    const total = parseInt(campoTotal.value);
    campoDisponiveis.max = isNaN(total) ? "" : total;
}

botoesEditar.forEach(botao => {
    botao.addEventListener("click", () => {
        campoId.value = botao.dataset.id;
        campoNome.textContent = botao.dataset.nome;
        campoPrecoDia.value = botao.dataset.precoDia;
        campoAtivo.value = botao.dataset.ativo;
        campoCategoria.value = botao.dataset.categoria;
        campoTotal.value = botao.dataset.total;
        campoDisponiveis.value = botao.dataset.disponivel;

        atualizarAvisos();

        modal.showModal();
    });
});

campoPrecoDia.addEventListener("input", atualizarAvisos);
campoTotal.addEventListener("input", atualizarAvisos);

btnFechar.addEventListener("click", () => {
    modal.close();
});

campoCancelar.addEventListener("click", () => {
    modal.close();
});

// ========== Modal de exclusão ==========

const modalExcluir = document.getElementById("modalExcluirEquipamento");

const campoIdExcluir = document.getElementById("idExcluirEquipamento");
const campoNomeExcluir = document.getElementById("nomeExcluirEquipamento");

const botoesExcluir = document.querySelectorAll(".botao-excluir-equipamento");

const btnFecharExcluir = document.getElementById("fecharModalExcluir");
const btnCancelarExcluir = document.getElementById("cancelarExcluir");

// Abrir modal
botoesExcluir.forEach(botao => {

    botao.addEventListener("click", () => {

        campoIdExcluir.value = botao.dataset.id;
        campoNomeExcluir.textContent = botao.dataset.nome;

        modalExcluir.showModal();

    });

});

// Fechar modal
btnFecharExcluir.addEventListener("click", () => {
    modalExcluir.close();
});

btnCancelarExcluir.addEventListener("click", () => {
    modalExcluir.close();
});