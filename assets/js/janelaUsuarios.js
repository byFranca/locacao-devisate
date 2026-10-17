const modal = document.getElementById("modalPerfil");
const campoId = document.getElementById("idUsuario");
const campoNome = document.getElementById("nomeUsuario");
const campoPerfil = document.getElementById("perfil");
const campoAtivo = document.getElementById("ativo");
const avisoPerfil = document.getElementById("avisoPerfil");

const botoesEditar = document.querySelectorAll(".botao-editar-perfil");

botoesEditar.forEach((botao) => {
    botao.addEventListener("click", () => {
        campoId.value = botao.dataset.id;
        campoNome.textContent = botao.dataset.nome;
        campoPerfil.value = botao.dataset.perfil;
        campoAtivo.value = botao.dataset.ativo;

        atualizarAviso();

        modal.showModal();
    });
});

function atualizarAviso() {
    avisoPerfil.hidden = campoPerfil.value !== "ADMIN";
}

campoPerfil.addEventListener("change", atualizarAviso);

document.getElementById("fecharModal").addEventListener("click", () => {
    modal.close();
});

document.getElementById("cancelarModal").addEventListener("click", () => {
    modal.close();
});