function validarFormulario() {

    let campoemail = document.getElementById("email");
    let email = campoemail.value.trim();

    if (!email) {
        alert("Preencha o campo e-mail!");
        campoemail.focus();
        return false;
    }

    let regex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

    if (!regex.test(email)) {
        alert("Informe um e-mail válido, por exemplo: seuemail@exemplo.com");
        campoemail.focus();
        return false;
    }

    return true;
}
