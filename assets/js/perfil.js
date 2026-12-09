
const campoNome = document.getElementById("nome");
const campoEmail = document.getElementById("email");
const campoCpf_cnpj = document.getElementById("cpf_cnpj");
const campoTelefone = document.getElementById("telefone");
const campoCep = document.getElementById("cep");
const campoEstado = document.getElementById("estado");

function conferirNome() {
    campoNome.setCustomValidity(
        campoNome.value.trim().length < 3 ? "Informe um nome válido." : ""
    );
}

campoNome.addEventListener("input", conferirNome);

function conferirEmail() {
    campoEmail.setCustomValidity(
        !campoEmail.validity.valid ? "Informe um e-mail válido." : ""
    );
}

campoEmail.addEventListener("input", conferirEmail);

function arrumarCpf_cnpj(valor) {
    const n = valor.replace(/\D/g, "").slice(0, 14);

    if (n.length <= 11) {
        return n
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    }

    return n
        .replace(/^(\d{2})(\d)/, "$1.$2")
        .replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3")
        .replace(/\.(\d{3})(\d)/, ".$1/$2")
        .replace(/(\d{4})(\d)/, "$1-$2");
}

function conferirCpf_cnpj() {
    const quantidade = campoCpf_cnpj.value.replace(/\D/g, "").length;

    campoCpf_cnpj.setCustomValidity(
        quantidade !== 11 && quantidade !== 14
            ? "Informe um CPF ou CNPJ completo."
            : ""
    );
}

campoCpf_cnpj.addEventListener("input", () => {
    campoCpf_cnpj.value = arrumarCpf_cnpj(campoCpf_cnpj.value);
    conferirCpf_cnpj();
});

function arrumarTelefone(valor) {
    const n = valor.replace(/\D/g, "").slice(0, 11);

    if (n.length <= 10) {
        return n
            .replace(/^(\d{2})(\d)/, "($1) $2")
            .replace(/(\d{4})(\d)/, "$1-$2");
    }

    return n
        .replace(/^(\d{2})(\d)/, "($1) $2")
        .replace(/(\d{5})(\d)/, "$1-$2");
}

function conferirTelefone() {
    const quantidade = campoTelefone.value.replace(/\D/g, "").length;

    campoTelefone.setCustomValidity(
        quantidade !== 10 && quantidade !== 11
            ? "Informe um telefone válido com DDD."
            : ""
    );
}

campoTelefone.addEventListener("input", () => {
    campoTelefone.value = arrumarTelefone(campoTelefone.value);
    conferirTelefone();
});

function arrumarCep(valor) {
    const n = valor.replace(/\D/g, "").slice(0, 8);

    return n.replace(/^(\d{5})(\d)/, "$1-$2");
}

function conferirCep() {
    const quantidade = campoCep.value.replace(/\D/g, "").length;

    campoCep.setCustomValidity(
        quantidade !== 0 && quantidade !== 8
            ? "Informe um CEP com 8 números."
            : ""
    );
}

campoCep.addEventListener("input", () => {
    campoCep.value = arrumarCep(campoCep.value);
    conferirCep();
});

function conferirEstado() {
    campoEstado.value = campoEstado.value.replace(/[^a-zA-Z]/g, "").slice(0, 2).toUpperCase();

    campoEstado.setCustomValidity(
        campoEstado.value.length !== 0 && campoEstado.value.length !== 2
            ? "Informe a sigla do estado com 2 letras."
            : ""
    );
}

campoEstado.addEventListener("input", conferirEstado);
