const inputQuantidade = document.getElementById("quantidade");
const espQuantidade = document.getElementById("resumo-quantidade");
const inputRetirada = document.getElementById("data_inicio");
const inputDevolucao = document.getElementById("data_prevista_devolucao");
const espDiaria = document.getElementById("resumo-periodo")
const espTotal = document.getElementById("resumo-total");
const espConta = document.getElementById("resumo-conta");
const espPreco = document.getElementById("resumo-diaria");
const btnEnviar = document.getElementById("botao_enviar");


function calcularDias(dataInicio, dataFim) {
    if (!dataInicio || !dataFim) {
        return;
    }

    let inicio = new Date(dataInicio);
    let fim = new Date(dataFim);

    let diferenca = fim - inicio;
    let dias = diferenca / (1000 * 24 * 3600);

    return dias;
}

function atualizarDias() {
    let dias = calcularDias(inputRetirada.value, inputDevolucao.value);
    espDiaria.textContent = dias ? dias + " Diaria(s)" : "- - -";
}

function marcarQuantidade() {
    let valor = inputQuantidade.value;
    espQuantidade.textContent = valor + " - Equipamento(s)";
}

function atualizarLimiteDataDevolucao() {
    inputDevolucao.value = "";

    if (!inputRetirada.value) {
        inputDevolucao.removeAttribute("min");
        return;
    }

    let limite = new Date(inputRetirada.value);
    limite.setDate(limite.getDate() + 1);
    inputDevolucao.setAttribute("min", limite.toISOString().split("T")[0]);
}

function atualizarTotal() {
    let dias = calcularDias(inputRetirada.value, inputDevolucao.value);
    if (!dias) {
        espTotal.textContent = "- - -";
        espConta.textContent = "- - -";
        btnEnviar.disabled = true;
        btnEnviar.classList.add("disabled");
        return;
    }
    let quantidade = inputQuantidade.value;
    let preco = parseFloat(espPreco.textContent);

    espTotal.textContent = "R$ " + dias * quantidade * preco;
    espConta.textContent = "R$ " + preco + " X " + dias + " X " + quantidade;
    btnEnviar.disabled = false;
    btnEnviar.classList.remove("disabled");
}

function atualizarDataRetirada() {
    atualizarLimiteDataDevolucao();
    atualizarDias();
    atualizarTotal();
}

function atualizarDataDevolucao() {
    atualizarDias();
    atualizarTotal();
}

function atualizarQuantidade() {
    marcarQuantidade()
    atualizarTotal();
}

inputQuantidade.addEventListener("change", atualizarQuantidade);
inputDevolucao.addEventListener("change", atualizarDataDevolucao);
inputRetirada.addEventListener("change", atualizarDataRetirada);

atualizarQuantidade();
atualizarDataDevolucao();
atualizarDataRetirada();
atualizarTotal();