<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$sql = "SELECT * FROM tb_pets";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>PETS Cadastrados | Bicho Bom</title>
    <link rel="stylesheet" href="listar.css">
</head>

<body>

    <header>
        <h1>Bicho Bom</h1>
        <p class="subtitulo">PETS Cadastrados</p>
    </header>

    <div class="painel-principal">
        <div>
            <h2>Lista de PETS</h2>

            <div class="grid-cards" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                <?php 
                $encontrou = false;
                while ($pet = $resultado->fetch(PDO::FETCH_ASSOC)) {$encontrou = true;
                ?>
                    <div class="card" style="width: 280px; max-width: 100%; display: flex; flex-direction: column; align-items: center;">
                        <?php if (!empty($pet["imagem"])) { ?>
                            <img src="uploads/<?php echo htmlspecialchars($pet["imagem"]); ?>" 
                                 alt="Foto do PET" 
                                 style="width: 100%; height: 220px; object-fit: cover; object-position: center top; border-radius: 10px; margin-bottom: 12px;">
                        <?php } ?>

                        <h3 style="text-transform: capitalize;"><?php echo htmlspecialchars($pet["nome_pet"]); ?></h3>

                        <p class="info-destaque">
                            Espécie: <?php echo htmlspecialchars($pet["especie_pet"]); ?><br>
                            Raça: <?php echo htmlspecialchars($pet["raca_pet"]); ?><br>
                            Sexo: <?php echo htmlspecialchars($pet["sexo_pet"]); ?><br>
                            Idade: <?php echo htmlspecialchars($pet["idade_pet"]); ?> <?php echo ($pet["idade_pet"] == 1) ? "ano" : "anos"; ?><br>
                            Tutor: <?php echo htmlspecialchars($pet["tutor_pet"]); ?>
                        </p>

                        <?php if (isset($_SESSION["tipo"]) && $_SESSION["tipo"] == "funcionario") { ?>
                            <div style="display: flex; gap: 10px; justify-content: center; width: 100%; margin-top: 10px;">
                                <a href="editar.php?id=<?php echo $pet["id_pet"]; ?>" class="botao-selecionar" style="margin: 0;">Editar</a>
                                <a href="excluir.php?id=<?php echo $pet["id_pet"]; ?>" class="botao-selecionar" style="background-color: #d9534f; margin: 0;">Excluir</a>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if (!$encontrou) { ?>
                    <p class="aviso-vazio">Nenhum PET cadastrado.</p>
                <?php } ?>
            </div>
        </div>

        <div class="rodape-painel">
            <a href="cadastrar_pet.php" class="botao-voltar">voltar</a>
        </div>
    </div>

</body>
</html>