<?php

include "config/conexao.php";

$nome_tutor     = $_POST['nome'];
$cpf_tutor      = $_POST['cpf'];
$email_tutor    = $_POST['email'];
$telefone_tutor = $_POST['telefone'];
$endereco_tutor = $_POST['endereco'];
$senha_tutor    = $_POST['senha'];

$senha = password_hash($senha_tutor, PASSWORD_DEFAULT);

$sql = "SELECT * FROM tb_tutores
        WHERE email_tutor = '$email_tutor' OR cpf_tutor = '$cpf_tutor'";
$resultado = $conexao->query($sql);

if ($resultado->rowCount() > 0) {
    echo "❌Erro: E-mail ou CPF já cadastrado!";
} else {
    $sql = "INSERT INTO tb_tutores (nome_tutor, cpf_tutor, email_tutor, telefone_tutor, endereco_tutor, senha_tutor)
            VALUES ('$nome_tutor', '$cpf_tutor', '$email_tutor', '$telefone_tutor', '$endereco_tutor', '$senha')";
    if ($conexao->query($sql)) {
        echo "✅Tutor cadastrado com sucesso!";
        echo "<br><a href='login.html'>Fazer Login</a>";
    } else {
        echo "❌Erro ao cadastrar o tutor!";
    }
}