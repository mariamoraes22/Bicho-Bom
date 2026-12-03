<?php

include "config/conexao.php";

$nome_funcionario = $_POST['nome'];
$email_funcionario = $_POST['email'];
$senha_funcionario = $_POST['senha'];

$senha = password_hash($senha_funcionario, PASSWORD_DEFAULT);

$sql = "SELECT * FROM tb_funcionarios
WHERE email_funcionario = '$email_funcionario'";
$resultado = $conexao->query($sql);

if ($resultado->rowCount() > 0) {
    echo "❌Erro: E-mail já cadastrado!";
} else {
    $sql = "INSERT INTO tb_funcionarios(nome_funcionario, email_funcionario, senha_funcionario)
            VALUES ('$nome_funcionario', '$email_funcionario', '$senha')";
    if ($conexao->query($sql)) {
        echo "✅Funcionário cadastrado com sucesso!";
        echo "<br><a href='login.html'>Fazer Login</a>";
    } else {
        echo "❌Erro ao cadastrar o funcionário!";
    }
}