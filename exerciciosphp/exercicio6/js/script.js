function validarFormulario(){

    const campotextarea = document.getElementById('texto');
    const textarea = campotextarea.value;

    const campocontador = document.getElementById('contador');
    const contador = campocontador.value;

    const regex = /\b[a-zA-ZÁ-Ùá-ù-]+\b/g;

    let palavrasTexto = textarea.match(regex);

    let numPalavras = palavrasTexto ? palavrasTexto.length : 0;
    
    campocontador.textContent = numPalavras;

} 