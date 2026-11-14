// AMPLIAR IMAGEM
function ampliarImagem(imagem) {

    document.getElementById("imagemAmpliada").style.display = "flex";

    document.getElementById("imagemGrande").src = imagem.src;

}

// FECHAR IMAGEM
function fecharImagem() {

    document.getElementById("imagemAmpliada").style.display = "none";

    document.getElementById("imagemGrande").src = "";

}