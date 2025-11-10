<?php
session_start();

if (!isset($_SESSION["produtos"])) {
    $_SESSION["produtos"] = array();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acao = $_POST["acao"];

    if ($acao == "Adicionar") {
        $produto = trim($_POST["produto"]);
        $preco = trim($_POST["preco"]);

        if ($produto != "" && $preco != "") {
            $_SESSION["produtos"][] = array("nome" => $produto, "preco" => $preco);
            echo "OK";
        }
    }

    if ($acao == "Mostrar lista") {
        echo "<h2>Lista de Produtos</h2>";

        if (count($_SESSION["produtos"]) > 0) {
            echo "<ul>";
            foreach ($_SESSION["produtos"] as $p) {
                echo "<li>" . htmlspecialchars($p["nome"]) . " - R$ " . htmlspecialchars($p["preco"]) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Nenhum produto cadastrado ainda.</p>";
        }

        echo '<a href="index.html">Voltar</a>';
    }

    if ($acao == "Limpar lista") {
        $_SESSION["produtos"] = array();
        echo "<h3>Lista apagada!</h3>";
        echo '<a href="index.html">Voltar</a>';
    }
}
?>
