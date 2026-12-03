<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$nome_pet    = $_POST['nome_pet'];
$tutor_pet   = $_POST['tutor_pet'];
$especie_pet = $_POST['especie_pet'];
$raca_pet    = $_POST['raca_pet'];
$sexo_pet    = $_POST['sexo_pet'];
$idade_pet   = $_POST['idade_pet'];
$nomeImagem  = null;

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido. Use JPG, PNG, WEBP ou GIF.");
    }
    if ($_FILES['imagem']['size'] > 2 * 1024 * 1024) {
        die("Imagem muito grande. Máximo 2 MB.");
    }

    $nomeImagem = uniqid("pets_") . "." . $extensao;
    move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $nomeImagem);
}

$sql = "INSERT INTO tb_pets (nome_pet, tutor_pet, especie_pet, raca_pet, sexo_pet, idade_pet, imagem)
        VALUES ('$nome_pet', '$tutor_pet', '$especie_pet', '$raca_pet', '$sexo_pet', '$idade_pet', '$nomeImagem')";

if ($conexao->query($sql)) {
    header("Location: listar_pets.php");
    exit;
} else {
    echo "Erro ao cadastrar seu PET!";
    echo "<br><a href='cadastrar_pet.php'>Voltar</a>";
}
?>