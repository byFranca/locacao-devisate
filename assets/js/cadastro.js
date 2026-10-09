const campoSenha = document.getElementById("senha");
const campoConfirmSenha = document.getElementById("confirmar_senha");
const campoTelefone = document.getElementById("telefone");
const campoCpf_cnpj = document.getElementById("cpf_cnpj");

function conferirSenhas() {
    campoConfirmSenha.setCustomValidity(
        campoConfirmSenha.value !== campoSenha.value ? "As senhas nao batem" : ""
    );
}

campoSenha.addEventListener("input", conferirSenhas);
campoConfirmSenha.addEventListener("input", conferirSenhas);

function arrumarCpf_cnpj(valor) {
    const n = valor.replace(/\D/g, "").slice(0, 14);

    if (n.length <= 11) {
        return n
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    }

    return n.replace(/^(\d{2})(\d)/, "$1.$2")
        .replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3")
        .replace(/\.(\d{3})(\d)/, ".$1/$2")
        .replace(/(\d{4})(\d)/, "$1-$2");
}

campoCpf_cnpj.addEventListener("input", () => {
    campoCpf_cnpj.value = arrumarCpf_cnpj(campoCpf_cnpj.value);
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

campoTelefone.addEventListener("input", ()=> {
    campoTelefone.value = arrumarTelefone(campoTelefone.value);
});