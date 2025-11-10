<?php

function sair(){
    echo"<br><a href='index.html'>Voltar</a>";
}

if($_SERVER['REQUEST_METHOD']==='POST'){

    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';

    if(empty($nome)){
        echo "O campo nome está vazio. <br>";
        //echo "<br><a href='index.html'>Voltar</a>";
        sair();
    }else if(empty($email)){
        echo "O campo e-mail está vazio. <br>";
        //echo "<br><a href='index.html'>Voltar</a>";
        sair();
    }else if(!empty($nome) && !empty($email)){
        echo "Nome: " . htmlspecialchars($nome) . "<br>";
        echo "E-mail: " . htmlspecialchars($email) . "<br>";
        //echo "<br> <a href='index.html'>Voltar</a>";
        sair();
    }
}
?>