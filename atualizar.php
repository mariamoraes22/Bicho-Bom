<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: listar_pets.php");
    exit;
}

include "config/conexao.php";

$id_pet       = $_POST["id_pet"];
$nome_pet     = $_POST["nome_pet"];
$tutor_pet    = $_POST["tutor_pet"];
$especie_pet  = $_POST["especie_pet"];
$raca_pet     = $_POST["raca_pet"];
$sexo_pet     = $_POST["sexo_pet"];
$idade_pet    = $_POST["idade_pet"];
$nomeImagem   = !empty($_POST["imagem_atual"]) ? $_POST["imagem_atual"] : null;

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido. Use JPG, PNG, WEBP ou GIF.");
    }
    if ($_FILES['imagem']['size'] > 2 * 1024 * 1024) {
        die("Imagem muito grande. Máximo 2 MB.");
    }

    $novaImagem = uniqid("pets_") . "." . $extensao;

    if (move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $novaImagem)) {
        // Apaga a foto antiga da pasta uploads se existir
        if (!empty($nomeImagem) && file_exists("uploads/" . $nomeImagem)) {
            unlink("uploads/" . $nomeImagem);
        }
        $nomeImagem = $novaImagem;
    }
}

$imagemSql = $nomeImagem ? "'$nomeImagem'" : "NULL";

$sql = "UPDATE tb_pets SET 
        nome_pet = '$nome_pet',
        tutor_pet = '$tutor_pet',
        especie_pet = '$especie_pet',
        raca_pet = '$raca_pet',
        sexo_pet = '$sexo_pet',
        idade_pet = '$idade_pet',
        imagem = $imagemSql
        WHERE id_pet = $id_pet";

if ($conexao->query($sql)) {
    header("Location: listar_pets.php");
    exit;
} else {
    echo "❌ Erro ao atualizar o PET!";
    echo "<br><a href='listar_pets.php'>Voltar</a>";
}
?>