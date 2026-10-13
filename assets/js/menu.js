const topo = document.getElementById("topo");
const botaoMenu = document.getElementById("botao-menu");
const imgMenu = document.getElementById("img-menu");

console.log(imgMenu.getAttribute("src"))

botaoMenu.addEventListener("click", function () {
    topo.classList.toggle("aberto");
    botaoMenu.classList.toggle("aberto");
    //if(imgMenu.getAttribute("src") == "../assets/imgs/menu_off.png"){
      //  imgMenu.setAttribute("src", "../assets/imgs/menu_on.png");
    //}else{
     //   imgMenu.setAttribute("src", "../assets/imgs/menu_off.png");
    //}
});