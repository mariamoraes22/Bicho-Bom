<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: listar.php");
    exit;
}

include "config/conexao.php";

$id = $_GET["id"];
$sql = "DELETE FROM tb_servicos WHERE id_servicos = $id";

if ($conexao->query($sql)) {
    header("Location: listar.php");
    exit;
} else {
    echo "❌ Erro ao excluir o serviço!";
    echo "<br><a href='listar.php'>Voltar</a>";
}
?>