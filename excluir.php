<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: listar_pets.php");
    exit;
}

include "config/conexao.php";

$id_pet = $_GET['id'];

$sql = "DELETE FROM tb_pets WHERE id_pet = $id_pet";

if ($conexao->query($sql)) {
    echo "✅PET excluído com sucesso!";
} else {
    echo "❌Erro ao excluir o PET!";
}
echo "<br><a href='listar_pets.php'>Voltar</a>";
?>