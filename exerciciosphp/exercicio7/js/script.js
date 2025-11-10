function validarSenha(event) {
    // Evita o envio automático do formulário
    if (event) event.preventDefault();

    let campoSenha = document.getElementById("senha");
    let senha = campoSenha.value.trim();

    // Expressão regular:
    // - Pelo menos 8 caracteres
    // - Pelo menos 1 letra maiúscula
    // - Pelo menos 1 número
    let regex = /^(?=.*[A-Z])(?=.*\d).{8,}$/;

    if (senha === "") {
        alert("Preencha o campo senha!");
        campoSenha.focus();
        return false;
    }

    if (!regex.test(senha)) {
        alert("Senha fraca! A senha deve ter pelo menos 8 caracteres, uma letra maiúscula e um número.");
        campoSenha.focus();
        return false;
    }

    // Se tudo certo, envia o formulário manualmente
    document.querySelector("form").submit();
    return true;
}
