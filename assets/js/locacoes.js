const busca = document.getElementById("busca-locacao");
const filtros = document.querySelectorAll(".filtro-promocao");
const cards = document.querySelectorAll(".locacao-card");
const vazio = document.getElementById("locacoes-vazio");

let filtroAtual = "todas";

function atualizarLista() {
    const termo = busca.value.trim().toLowerCase();
    let visiveis = 0;

    cards.forEach((card) => {
        const bateStatus = filtroAtual === "todas" || card.dataset.estado === filtroAtual;
        card.hidden = !(bateStatus && card.dataset.busca.includes(termo));
        if (!card.hidden) visiveis++;
    });

    vazio.style.display = visiveis === 0 ? "block" : "none";
}

filtros.forEach((botao) => {
    botao.addEventListener("click", () => {
        filtroAtual = botao.dataset.filtro;
        filtros.forEach((b) => b.classList.toggle("ativo", b === botao));
        atualizarLista();
    });
});

busca.addEventListener("input", atualizarLista);
atualizarLista();
