// Validação do formulário de equipamento (roda enquanto o usuário edita)

const form = document.querySelector(".gerenciar");

const descricao = document.getElementById("descricao");
const precoDia = document.getElementById("preco_dia");
const total = document.getElementById("total");
const disponivel = document.getElementById("disponivel");
const btnEnviar = document.getElementById("btn-enviar");

const LIMITE_DESCRICAO = 250;

// ---------- Funções de apoio ----------

function mostrarErro(campo, mensagem) {
    limparErro(campo);

    campo.classList.add("invalido");

    const aviso = document.createElement("small");
    aviso.className = "erro-campo";
    aviso.textContent = mensagem;

    campo.parentElement.appendChild(aviso);
}

function limparErro(campo) {
    campo.classList.remove("invalido");

    const aviso = campo.parentElement.querySelector(".erro-campo");
    if (aviso) {
        aviso.remove();
    }
}

// ---------- Validações (cada uma devolve true ou false) ----------

function validarDescricao() {
    if (descricao.value.length > LIMITE_DESCRICAO) {
        mostrarErro(descricao, "A descrição pode ter no máximo " + LIMITE_DESCRICAO + " caracteres.");
        return false;
    }
    limparErro(descricao);
    return true;
}

function validarPreco() {
    const valor = precoDia.value.trim();

    if (valor !== "" && Number(valor) < 0) {
        mostrarErro(precoDia, "O preço não pode ser negativo.");
        return false;
    }

    limparErro(precoDia);
    return true;
}

function validarTotal() {
    const valor = total.value.trim();

    if (valor !== "" && (Number(valor) < 0 || !Number.isInteger(Number(valor)))) {
        mostrarErro(total, "Use um número inteiro maior ou igual a zero.");
        return false;
    }

    limparErro(total);
    return true;
}

function validarDisponivel() {
    const valor = disponivel.value.trim();

    if (valor === "") {
        limparErro(disponivel);
        return true;
    }

    if (Number(valor) < 0 || !Number.isInteger(Number(valor))) {
        mostrarErro(disponivel, "Use um número inteiro maior ou igual a zero.");
        return false;
    }

    // só compara com o total se o total estiver preenchido
    if (total.value.trim() !== "" && Number(valor) > Number(total.value)) {
        mostrarErro(disponivel, "A quantidade disponível não pode ser maior que o total.");
        return false;
    }

    limparErro(disponivel);
    return true;
}

// ---------- Roda quando qualquer campo do formulário muda ----------

form.addEventListener("input", function (evento) {
    const id = evento.target.id;

    if (id === "descricao") {
        validarDescricao();
    }

    if (id === "preco_dia") {
        validarPreco();
    }

    if (id === "total") {
        validarTotal();
        validarDisponivel();
    }

    if (id === "disponivel") {
        validarDisponivel();
    }
});


form.addEventListener("submit", function (evento) {
    const primeiroInvalido = form.querySelector(".invalido");

    if (primeiroInvalido) {
        evento.preventDefault();
        primeiroInvalido.focus();
    }
});