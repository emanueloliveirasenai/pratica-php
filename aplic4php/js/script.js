function validarFormulario() {

    const numero = document.getElementById("numero").value.trim();
    const limite = document.getElementById("limite").value.trim();
    const regex = /^[0-9]+$/; // apenas números inteiros positivos

    if (numero === "" || limite === "") {
        alert("Por favor, preencha todos os campos!");
        return false;
    }

    if (!regex.test(numero) || !regex.test(limite)) {
        alert("Digite apenas números inteiros positivos!");
        return false;
    }

    if (parseInt(limite) <= parseInt(numero)) {
        alert("O limite deve ser maior que o número!");
        return false;
    }

    return true; // formulário válido
}
