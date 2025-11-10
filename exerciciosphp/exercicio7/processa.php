<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senha = $_POST["senha"];

    if (preg_match("/^(?=.*[A-Z])(?=.*\d).{8,}$/", $senha)) {
        echo "<h2>Senha aceita</h2>";
    } else {
        echo "<h2>Senha fraca</h2>";
    }
}
?>
