function validaFormulario(){
        
    const v1 = document.getElementById('valor1').value;
    const v2 = document.getElementById('valor2').value;

    //reger para numeros (inteiros ou decimal, com sinal opcional)
    const numRegex = /^\s*[+-]?(\d+(\.\d+)?|\.\d+)\s*$/;

    if (!numRegex.test(v1) || !numRegex.test(v2)) {
        alert('Por favor, insira numeros validos(ex: 12, -3.5');
        return false;
    }
    return true;
}