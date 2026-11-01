const campoCep = document.getElementById("cep");
const campoLogradouro = document.getElementById("endereco_rua");
const campoUf = document.getElementById("estado");
const campoCidade = document.getElementById("cidade");

async function preecherCampos(inputCep) {
    try {
        const cep = inputCep.replace("-", "");
        const url = `https://viacep.com.br/ws/${cep}/json/`;
        const resposta = await fetch(url);
        const dados = await resposta.json();

        if (dados.erro) {
            console.log("cep invalido");
            return;
        }

        campoLogradouro.value = dados.logradouro;
        campoCidade.value = dados.localidade;
        campoUf.value = dados.uf;

    } catch (error) {
        console.log("Erro ao pegar cep: " + error);
    }

}

function mascaraCep(input) {
    let valor = input.value.replace(/\D/g, "");
    valor = valor.slice(0, 8);
    if (valor.length > 5) {
        valor = valor.replace(/(\d{5})(\d)/, "$1-$2");
    }
    if (valor.replace("-", "").length == 8) {
        preecherCampos(valor);
    }
    input.value = valor;
}


campoCep.addEventListener("input", () => mascaraCep(campoCep));
