function validarFormulario() {
    const n1 = document.getElementById("nota1");
    const nota1 = n1.value.trim();
    const n2 = document.getElementById("nota2");
    const nota2 = n2.value.trim();
    const n3 = document.getElementById("nota3");
    const nota3 = n3.value.trim();
    const n4 = document.getElementById("nota4");
    const nota4 = n4.value.trim();

    const regex = /^(10|[0-9](\.[0-9])?)$/; 

    if(!nota1){
        alert("Preencha a nota do campo nota 1");
        n1.focus();
        return false;
    } else if (!nota2){
        alert("Preencha a nota do campo nota 2");
        n2.focus();
        return false;
    } else if (!nota3){
        alert("Preencha a nota do campo nota 3");
        n3.focus();
        return false;
    } else if (!nota4){
        alert("Preencha a nota do campo nota 4");
        n4.focus();
        return false;
    }

    if(!regex.test(nota1)){
        alert("As notas devem ser números entre 0 e 10!");
        n1.focus();
        return false;
    } else if(!regex.test(nota2)){
        alert("As notas devem ser números entre 0 e 10!");
        n2.focus();
        return false;
    } else if (!regex.test(nota3)){
        alert("As notas devem ser números entre 0 e 10!");
        n3.focus();
        return false;
    } else if (!regex.test(nota4)){
        alert("As notas devem ser números entre 0 e 10!");
        n4.focus();
        return false;
    }

    alert("Todas as notas são válidas!");   

    return true;

}