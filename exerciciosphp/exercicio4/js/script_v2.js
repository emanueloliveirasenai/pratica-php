function validarFormulario(){

    let camponum1 = document.getElementById('num1');
    let num1 = camponum1.value.trim();
    let camponum2 = document.getElementById('num2');
    let num2 = camponum2.value.trim();

    if(!num1){
        alert("Preencha o campo 1");
        camponum1.focus();
        return false;
    } else if (!num2){
        alert("Preencha o campo 2");
        camponum2.focus();
        return false;
    }

    if(num2 < num1){
        alert("O número inicial deve ser menor que o número final.");
        return false;
    }

    return true;
}