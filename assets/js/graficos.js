
const URL_API = `${BASE_URL}/api/graficos.php`;


function pegarCorCSS(variavel) {
    return getComputedStyle(document.documentElement)
        .getPropertyValue(variavel)
        .trim();
}

const graficos = [];

function atualizarCoresGrafico(grafico) {

    const corTexto = pegarCorCSS("--cor-texto-principal");
    const corSecundaria = pegarCorCSS("--cor-texto-secundario");
    const corDestaque = pegarCorCSS("--cor-destaque");

    grafico.data.datasets.forEach(dataset => {

        if (dataset.type === "doughnut") return;

        if (grafico.config.type === "line") {
            dataset.borderColor = corDestaque;
        }

        if (grafico.config.type === "bar") {
            dataset.backgroundColor = corDestaque;
        }

    });

    grafico.options.plugins.legend.labels.color = corTexto;

    if (grafico.options.plugins.title) {
        grafico.options.plugins.title.color = corTexto;
    }

    if (grafico.options.scales) {

        Object.values(grafico.options.scales).forEach(eixo => {
            eixo.ticks.color = corSecundaria;
        });

    }

    grafico.update();
}

function criarGrafico(id, tipo, titulo, rotulos, valores) {

    const canvas = document.getElementById(id);



    if (!canvas) {
        console.error("Canvas não encontrado:", id);
        return;
    }

    let configuracoes = {};

    switch (tipo) {

        case "doughnut":

            configuracoes = {
                type: "doughnut",
                data: {
                    labels: rotulos,
                    datasets: [{
                        label: titulo,
                        data: valores,
                        backgroundColor: [
                            pegarCorCSS("--cor-destaque"),
                            pegarCorCSS("--cor-sucesso"),
                            pegarCorCSS("--cor-erro")
                        ], borderColor: pegarCorCSS("--cor-texto-principal"),
                        borderWidth: 2
                    }]
                }, options: {
                    ...configuracoes.options,

                    plugins: {
                        ...configuracoes.options?.plugins,

                        title: {
                            display: true,
                            text: titulo,
                            color: pegarCorCSS("--cor-texto-principal")
                        },

                        legend: {
                            ...configuracoes.options?.plugins?.legend,
                            labels: {
                                ...configuracoes.options?.plugins?.legend?.labels,
                                color: pegarCorCSS("--cor-texto-principal")
                            }
                        }
                    }
                }
            };

            break;


        case "bar":

            configuracoes = {
                type: "bar",
                data: {
                    labels: rotulos,
                    datasets: [{
                        label: titulo,
                        data: valores,
                        backgroundColor: pegarCorCSS("--cor-destaque-texto")
                    }]
                }, options: {
                    ...configuracoes.options,

                    plugins: {
                        ...configuracoes.options?.plugins,

                        title: {
                            display: true,
                            text: titulo,
                            color: pegarCorCSS("--cor-texto-principal")
                        },

                        legend: {
                            ...configuracoes.options?.plugins?.legend,
                            labels: {
                                ...configuracoes.options?.plugins?.legend?.labels,
                                color: pegarCorCSS("--cor-texto-principal")
                            }
                        }
                    },

                    scales: {
                        x: {
                            ticks: {
                                color: pegarCorCSS("--cor-texto-secundario")
                            },
                            grid: {
                                color: pegarCorCSS("--cor-borda")
                            }
                        },
                        y: {
                            ticks: {
                                color: pegarCorCSS("--cor-texto-secundario")
                            },
                            grid: {
                                color: pegarCorCSS("--cor-borda")
                            }
                        }
                    }
                }
            };

            break;


        case "line":

            configuracoes = {
                type: "line",
                data: {
                    labels: rotulos,
                    datasets: [{
                        label: titulo,
                        data: valores,
                        borderColor: pegarCorCSS("--cor-destaque"),
                        tension: 0.3
                    }]
                }, options: {
                    ...configuracoes.options,

                    plugins: {
                        ...configuracoes.options?.plugins,

                        title: {
                            display: true,
                            text: titulo,
                            color: pegarCorCSS("--cor-texto-principal")
                        },

                        legend: {
                            ...configuracoes.options?.plugins?.legend,
                            labels: {
                                ...configuracoes.options?.plugins?.legend?.labels,
                                color: pegarCorCSS("--cor-texto-principal")
                            }
                        }
                    },

                    scales: {
                        x: {
                            ticks: {
                                color: pegarCorCSS("--cor-texto-secundario")
                            },
                            grid: {
                                color: pegarCorCSS("--cor-borda")
                            }
                        },
                        y: {
                            ticks: {
                                color: pegarCorCSS("--cor-texto-secundario")
                            },
                            grid: {
                                color: pegarCorCSS("--cor-borda")
                            }
                        }
                    }
                }
            };

            break;


        default:
            console.error("Tipo de gráfico não reconhecido:", tipo);
            return;
    }



    const grafico = new Chart(canvas, configuracoes);

    graficos.push(grafico);

    return grafico;
}

const observadorTema = new MutationObserver(() => {

    graficos.forEach(grafico => {
        atualizarCoresGrafico(grafico);
    });

});

observadorTema.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ["data-tema", "data-status"]
});


function carregarGraficosAdmin(dados) {

    const s = dados.situacaoPorEquipamento;

    // ID 1 - Situação dos equipamentos
    criarGrafico(
        "grafico1",
        "doughnut",
        "Situação dos equipamentos",
        ["Disponíveis", "Esgotados", "Inativos"],
        [
            Number(s.disponiveis),
            Number(s.esgotados),
            Number(s.inativos)
        ]
    );

    // ID 2 - Locações por categoria
    criarGrafico(
        "grafico2",
        "bar",
        "Locações por categoria",
        dados.locacoesPorCategoria.map(item => item.rotulo),
        dados.locacoesPorCategoria.map(item => Number(item.total))
    );

    // ID 3 - Locações por situação
    criarGrafico(
        "grafico3",
        "bar",
        "Locações por situação",
        dados.locacoesPorSituacao.map(item => item.status),
        dados.locacoesPorSituacao.map(item => Number(item.total))
    );

    // ID 4 - Faturamento por mês
    criarGrafico(
        "grafico4",
        "line",
        "Faturamento por mês (R$)",
        dados.faturamentoPorMes.map(item => item.rotulo),
        dados.faturamentoPorMes.map(item => Number(item.total))
    );

    // ID 5 - Equipamentos por marca
    criarGrafico(
        "grafico5",
        "bar",
        "Equipamentos por marca",
        dados.equipamentosPorMarca.map(item => item.marca),
        dados.equipamentosPorMarca.map(item => Number(item.total))
    );

    // ID 6 - Promoções de equipamentos
    criarGrafico(
        "grafico6",
        "doughnut",
        "Promoções de equipamentos",
        ["Com promoção", "Sem promoção"],
        [
            Number(dados.promocoesPorEquipamento.com_promocao),
            Number(dados.promocoesPorEquipamento.sem_promocao)
        ]
    );

    // ID 7 - Locações por mês
    criarGrafico(
        "grafico7",
        "line",
        "Locações por mês",
        dados.locacoesPorMes.map(item => item.mes),
        dados.locacoesPorMes.map(item => Number(item.total))
    );
}
function carregarGraficosCliente(dados) {

    // ID 1 - Situação das minhas locações
    criarGrafico(
        "grafico1",
        "doughnut",
        "Situação das minhas locações",
        dados.situacaoLocacoesUsuario.map(item => item.rotulo),
        dados.situacaoLocacoesUsuario.map(item => Number(item.total))
    );

    // ID 2 - Gastos por categoria
    criarGrafico(
        "grafico2",
        "doughnut",
        "Gastos por categoria (R$)",
        dados.gastoPorCategoria.map(item => item.rotulo),
        dados.gastoPorCategoria.map(item => Number(item.total))
    );

    // ID 3 - Gastos por mês
    criarGrafico(
        "grafico3",
        "line",
        "Meus gastos por mês (R$)",
        dados.gastosPorMes.map(item => item.mes),
        dados.gastosPorMes.map(item => Number(item.total))
    );

    // ID 4 - Quantidade de locações por mês
    // Depende da criação do novo método PHP
    if (dados.locacoesPorMesUsuario) {

        criarGrafico(
            "grafico4",
            "bar",
            "Minhas locações por mês",
            dados.locacoesPorMesUsuario.map(item => item.mes),
            dados.locacoesPorMesUsuario.map(item => Number(item.total))
        );
    }

    // ID 5 - Gastos por locação
    // Depende da criação do novo método PHP
    if (dados.gastosPorLocacaoUsuario) {

        criarGrafico(
            "grafico5",
            "bar",
            "Gastos por locação (R$)",
            dados.gastosPorLocacaoUsuario.map(item => item.rotulo),
            dados.gastosPorLocacaoUsuario.map(item => Number(item.total))
        );
    }
}

async function carregarGraficos() {

    const loading = document.getElementById("loading");



    loading.style.display = "flex";


    try {

        const resposta = await fetch(URL_API);

        if (!resposta.ok) {
            throw new Error("Erro na API: " + resposta.status);
        }

        const dados = await resposta.json();

        if (dados.perfil === "ADMIN") {
            carregarGraficosAdmin(dados)
        } else {
            carregarGraficosCliente(dados);

        }


    } catch (erro) {

        console.error(erro);

    } finally {

        loading.style.display = "none";

    }
}


carregarGraficos();
