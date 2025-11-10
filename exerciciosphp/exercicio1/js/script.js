function validarFormulario(){

    let nome1 = document.getElementById("nome");
    let nome = nome1.value.trim();

    if(nome === ""){
        alert("Preencha o campo nome corretamente");
        nome1.focus();
        return false;
    }
}