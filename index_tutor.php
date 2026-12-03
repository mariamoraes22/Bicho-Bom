<?php

session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "tutor") {
    header("Location: login.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Área do Tutor | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>

        <h2>Bem-vindo, <?php echo $_SESSION["nome_tutor"]; ?>!</h2>

        <p>Que alegria te ver aqui!🤗</p>
        <p>Nosso objetivo é oferecer serviços de qualidade para o seu PET!💙</p>
        <p>Nos diga, o que você deseja?</p>

        <a href="cadastrar_pet.php">Cadastrar o seu PET</a>

        <br><br>

        <a href="listar.php">Ver nossos Serviços</a>

        <br><br>

        <a href="sobre.html">Sobre a Clínica</a>

        <br><br>

        <a href="logout.php">🏃‍♀️‍➡️Sair</a>

    </div>

</body>
</html>