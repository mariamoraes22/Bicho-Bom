<?php

session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: login.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Área do Funcionário | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="img/logo.png" alt="Logo Bicho Bom" style="width: 120px; height: auto; margin-bottom: 10px; border-radius: 15px;">

        <h1>Bicho Bom</h1>

        <h2>Bem-vindo, <?php echo $_SESSION["nome_funcionario"]; ?>!</h2>

        <p>Painel Administrativo 🛠️</p>
        <p>Nos diga, o que você deseja gerenciar hoje?</p>

        <a href="cadastro_usuario.html">Cadastrar Funcionário</a>

        <br><br>

        <a href="cadastrar_pet.php">Cadastrar PET</a>

        <br><br>

        <a href="listar_pets.php">Ver PETS</a>

        <br><br>

        <a href="listar.php">Ver Serviços</a>

        <br><br>

        <a href="cadastrar_servico.php">Cadastrar um Serviço</a>

        <br><br>

        <a href="sobre.html">Sobre a Clínica</a>

        <br><br>

        <a href="logout.php">🏃‍♀️‍➡️Sair</a>

    </div>

</body>
</html>