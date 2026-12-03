<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar PET | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Cadastro de PET</p>

        <div class="formulario">
            <h2>Novo PET</h2>
            <form action="cadastrar.php" method="POST" enctype="multipart/form-data">

                <label for="nome_pet">Nome do PET:</label>
                <input type="text" id="nome_pet" name="nome_pet" placeholder="Ex.: Thor" required>

                <label for="tutor_pet">Dono (Nome do Tutor):</label>
                <input type="text" id="tutor_pet" name="tutor_pet" placeholder="Ex.: Maria Silva" required>

                <label for="especie_pet">Espécie:</label>
                <select id="especie_pet" name="especie_pet" required>
                    <option value="">Selecione a espécie</option>
                    <option value="Cachorro">Cachorro</option>
                    <option value="Gato">Gato</option>
                    <option value="Ave">Ave</option>
                    <option value="Roedor">Roedor</option>
                    <option value="Outro">Outro</option>
                </select>

                <label for="raca_pet">Raça:</label>
                <input type="text" id="raca_pet" name="raca_pet" placeholder="Ex.: Golden Retriever" required>

                <label for="sexo_pet">Sexo:</label>
                <select id="sexo_pet" name="sexo_pet" required>
                    <option value="">Selecione o sexo</option>
                    <option value="Macho">Macho</option>
                    <option value="Fêmea">Fêmea</option>
                </select>

                <label for="idade_pet">Idade (anos):</label>
                <input type="number" id="idade_pet" name="idade_pet" min="0" placeholder="Ex.: 2" required>

                <label for="imagem">Foto do PET:</label>
                <input type="file" id="imagem" name="imagem" accept="image/*">

                <button type="submit">Cadastrar PET</button>
            </form>

            <a href="listar_pets.php"><button type="button">Ver PETS</button></a>

            <?php if (isset($_SESSION["tipo"]) && $_SESSION["tipo"] == "tutor") { ?>
                <a href="index_tutor.php"><button type="button">Voltar</button></a>
            <?php } else { ?>
                <a href="index.php"><button type="button">Voltar</button></a>
            <?php } ?>
        </div>
    </div>
</body>
</html>