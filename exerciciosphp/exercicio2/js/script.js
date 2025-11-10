function validarFormulario(){
    
    let campnum = document.getElementById('num');
    let num = campnum.value.trim();

    let regex = /^[0-9]+$/;

    if(!regex.test(num)){
        alert("Insira somente números no campo!")
        campnum.focus();
        return false;
    }

    return true;
}