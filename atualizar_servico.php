<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: listar.php");
    exit;
}

include "config/conexao.php";

$id    = $_POST["id_servicos"];
$nome  = $_POST["nome_servico"];
$desc  = $_POST["desc_servico"];
$preco = $_POST["preco_servico"];
$data  = $_POST["data_servico"];
$hora  = $_POST["hora_servico"];

$sql = "UPDATE tb_servicos SET 
        nome_servico = '$nome',
        desc_servico = '$desc',
        preco_servico = '$preco',
        data_servico = '$data',
        hora_servico = '$hora'
        WHERE id_servicos = $id";

if ($conexao->query($sql)) {
    header("Location: listar.php");
    exit;
} else {
    echo "❌ Erro ao atualizar o serviço!";
    echo "<br><a href='listar.php'>Voltar</a>";
}
?>