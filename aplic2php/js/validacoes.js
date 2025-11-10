function validarFormulario(){


    let camponome = document.getElementById('nome');
    let nome = camponome.value.trim();
    let campoemail = document.getElementById('email');
    let email = campoemail.value.trim();

    if(nome===""){
        alert("Preencha o campo nome:");
        nome.focus();
        return false;
    }else if(email===""){
        alert("Preencha o campo E-mail:");
        email.focus();
        return false;
    }
}