<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: listar_pets.php");
    exit;
}

include "config/conexao.php";

$id_pet = $_GET["id"];

$sql = "SELECT * FROM tb_pets WHERE id_pet = $id_pet";
$resultado = $conexao->query($sql);
$pet = $resultado->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar PET | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>
        <p class="subtitulo">Editar PET</p>

        <div class="formulario">

            <h2>Alterar PET</h2>
            <form action="atualizar.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_pet" value="<?php echo $pet["id_pet"]; ?>">
                <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($pet["imagem"] ?? ""); ?>">

                <?php if (!empty($pet["imagem"])) { ?>
                    <div style="text-align: center; margin-bottom: 15px;">
                        <img src="uploads/<?php echo htmlspecialchars($pet["imagem"]); ?>" 
                             alt="Foto atual do PET" 
                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                    </div>
                <?php } ?>

                <label for="nome_pet">Nome do PET:</label>
                <input type="text" id="nome_pet" name="nome_pet" value="<?php echo htmlspecialchars($pet["nome_pet"]); ?>" required>

                <label for="tutor_pet">Dono (Nome do Tutor):</label>
                <input type="text" id="tutor_pet" name="tutor_pet" value="<?php echo htmlspecialchars($pet["tutor_pet"]); ?>" required>

                <label for="especie_pet">Espécie:</label>
                <select id="especie_pet" name="especie_pet" required>
                    <option value="">Selecione a espécie</option>
                    <option value="Cachorro" <?php if ($pet["especie_pet"] == "Cachorro") echo "selected"; ?>>Cachorro</option>
                    <option value="Gato" <?php if ($pet["especie_pet"] == "Gato") echo "selected"; ?>>Gato</option>
                    <option value="Ave" <?php if ($pet["especie_pet"] == "Ave") echo "selected"; ?>>Ave</option>
                    <option value="Roedor" <?php if ($pet["especie_pet"] == "Roedor") echo "selected"; ?>>Roedor</option>
                    <option value="Outro" <?php if ($pet["especie_pet"] == "Outro") echo "selected"; ?>>Outro</option>
                </select>

                <label for="raca_pet">Raça:</label>
                <input type="text" id="raca_pet" name="raca_pet" value="<?php echo htmlspecialchars($pet["raca_pet"]); ?>" required>

                <label for="sexo_pet">Sexo:</label>
                <select id="sexo_pet" name="sexo_pet" required>
                    <option value="">Selecione o sexo</option>
                    <option value="Macho" <?php if ($pet["sexo_pet"] == "Macho") echo "selected"; ?>>Macho</option>
                    <option value="Fêmea" <?php if ($pet["sexo_pet"] == "Fêmea") echo "selected"; ?>>Fêmea</option>
                </select>

                <label for="idade_pet">Idade (anos):</label>
                <input type="number" id="idade_pet" name="idade_pet" min="0" value="<?php echo htmlspecialchars($pet["idade_pet"]); ?>" required>

                <label for="imagem">Foto do PET (deixe vazio para manter a atual):</label>
                <input type="file" id="imagem" name="imagem" accept="image/*">

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar_pets.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>