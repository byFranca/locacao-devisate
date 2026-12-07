const topo = document.getElementById("topo");
const botaoMenu = document.getElementById("botao-menu");
const imgMenu = document.getElementById("img-menu");

botaoMenu.addEventListener("click", function () {
  topo.classList.toggle("aberto");
  botaoMenu.classList.toggle("aberto");
  if (imgMenu.getAttribute("src") == `${BASE_URL}/assets/imgs/menu_off.png`) {
    imgMenu.setAttribute("src", `${BASE_URL}/assets/imgs/menu_on.png`);
  } else {
    imgMenu.setAttribute("src", `${BASE_URL}/assets/imgs/menu_off.png`);
  }
});


document.addEventListener("DOMContentLoaded", () => {

  const modal = document.getElementById("demoModal");
  const fechar = document.getElementById("fecharDemo");

  fechar.addEventListener("click", () => {
    modal.hidden = true;
  });

});