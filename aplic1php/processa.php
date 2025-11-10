<?php

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $mensagem = $_POST['mensagem'];



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <title>Dados Recebidos</title>
    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .resultado{
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 350px;
        }

        h2{
            text-align: center;
            color: #333;
        }

        p{
            margin: 10px 0;
            font-size: 16px;
        }

        span{
            font-weight: bold;
        }
        .btn-voltar{
            display: flex;
            justify-content: center;
            color:white;
            padding: 5px 10px;
            background-color: #007bff;
            text-decoration: none;;
            border-radius: 10px;
            transition: background-color 0.5s ease;
            transform: translateY(-10px);
        }
        .btn-voltar:hover{

            background-color: #0255aeff;
        }
    </style>
</head>
<body>
        <div class="resultado">
            <h2>Dados Recebidos</h2>
            <!-- Use <span> quando quiser aplicar (css) em parte de um texto --> 
            <p><span>Nome: </span><?php echo htmlspecialchars($nome);?></p>
            <p><span>E-mail: </span><?php echo htmlspecialchars($email);?></p>
            <p><span>Mensagem: </span><?php echo htmlspecialchars($mensagem)?></p>
            <?php echo "<br><a class='btn-voltar' href='index.html'>Voltar</a>"; ?>
            <!--Fazer um arquivo html dentro de um php, usando o echo para fazer o arquivo aparecer 
            faz com que o arquivo fique oculto ao clicar um f12 no navegador, tendo assim mais 
            segurança no código.-->
        </div>
</body>
</html>