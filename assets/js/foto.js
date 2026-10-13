let inputImagem = document.getElementById('imagem')
let imgHtml= document.getElementById('foto')
inputImagem.addEventListener('change',()=>{
    let arquivo = inputImagem.files[0]
    if(arquivo){
        imgHtml.src=URL.createObjectURL(arquivo)
    }
})