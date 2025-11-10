function validarFormulario(){

    const campoNome = document.getElementById('nome');
    const nome = campoNome.value.trim();
    const regexNome = /^[A-Za-zÀ-ÿ\s]+$/;
    const campoEmail = document.getElementById('email');
    const email = campoEmail.value.trim();
    const regexEmail = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    const campoIdade = document.getElementById('idade');
    const idade = campoIdade.value.trim();
    const regexIdade = /^[0-9]+$/;

    if(!campoNome.value){
        alert("O campo nome está vazio, por favor preencha!");
        campoNome.focus();
        return false;
    } else if(!campoEmail.value){
        alert("O campo E-mail está vazio, por favor preencha!");
        campoEmail.focus();
        return false;
    } else if(!campoIdade.value){
        alert("O campo idade está vazio, por favor preencha!");
        campoIdade.focus();
        return false;
    }

    if(!regexNome.test(nome)){
        alert("O nome deve conter apenas letras e espaço!");
        campoNome.focus();
        return false;
    }
    if(!regexEmail.test(email)){
        alert("Digite um e-mail válido exemplo \n seuemail@exemplo.com");
        campoEmail.focus();
        return false;
    }
    if(!regexIdade.test(idade)){
        alert("O campo idade deve conter apenas números!");
        campoIdade.focus();
        return false;
    }
    
    return true;

}