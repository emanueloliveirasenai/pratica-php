function validarFormulario(){
    
    const numero = document.getElementById('numeroMax');
    const num = numero.value.trim();

    if(!numero.value){
        alert("Preencha o campo corretamente!");
        numero.focus();
        return false;
    }

    const regex = /^[0-9]+$/;
    if(!regex.test(num)){
        alert("Preencha o campo somente com números!");
        numero.focus();
        return false;
    }

    return true;
}