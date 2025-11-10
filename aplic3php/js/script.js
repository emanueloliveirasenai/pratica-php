function validarFormulario() {

    const inicio = document.getElementById("inicio").value.trim();
    const fim = document.getElementById("fim").value.trim();

    // Expressão regular para números inteiros
    const regexNumero = /^-?\d+$/;

    if (inicio === "" || fim === "") {
        alert("Preencha todos os campos!");
        return false;
    }

    if (!regexNumero.test(inicio) || !regexNumero.test(fim)) {
        alert("Digite apenas números inteiros válidos!");
        return false;
    }

    if (parseInt(inicio) > parseInt(fim)) {
        alert("O número inicial deve ser menor ou igual ao número final!");
        return false;
    }

    return true; // Se passou em tudo, envia o formulário
}
