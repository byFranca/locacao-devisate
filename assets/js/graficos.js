
const URL_API = `${BASE_URL}/api/graficos.php`;
function criarGrafico(tipo, titulo, rotulos, valores) {
    const canvas = document.getElementById("grafico");

    new Chart(canvas, {
        type: tipo,
        data: {
            labels: rotulos,
            datasets: [{ label: titulo, data: valores }]
        }
    });
}

async function carregarGraficos() {
    const resposta = await fetch(URL_API);

    if (!resposta.ok) {
        console.error("Erro na API:", resposta.status);
        return;
    }

    const dados = await resposta.json();
    console.log(dados);

    if (dados.perfil === "ADMIN") {
        const s = dados.situacaoPorEquipamento;
        criarGrafico("doughnut", "Equipamentos",
            ["Disponíveis", "Esgotados", "Inativos"],
            [s.disponiveis, s.esgotados, s.inativos]);
    } else {
        const gastos = dados.gastosPorMes;
        criarGrafico("line", "Meus gastos (R$)",
            gastos.map(item => item.mes),
            gastos.map(item => Number(item.total)));
    }
}

carregarGraficos();