<?php

include "config/conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM tb_funcionarios
        WHERE email_funcionario = '$email'";
$resultado = $conexao->query($sql);

if ($resultado->rowCount() > 0) {
    $usuario = $resultado->fetch(PDO::FETCH_ASSOC);

    if (password_verify($senha, $usuario['senha_funcionario'])) {
        session_start();
        $_SESSION['usuario'] = $usuario['nome_funcionario'];
        $_SESSION['nome_funcionario'] = $usuario['nome_funcionario'];
        $_SESSION['tipo'] = 'funcionario';
        header("Location: index.php");
        exit();
    } else {
        echo "❌Senha incorreta!";
        echo "<br><a href='login.html'>Voltar</a>";
        exit();
    }
}

$sql_tutor = "SELECT * FROM tb_tutores
              WHERE email_tutor = '$email'";
$resultado_tutor = $conexao->query($sql_tutor);

if ($resultado_tutor->rowCount() > 0) {
    $tutor = $resultado_tutor->fetch(PDO::FETCH_ASSOC);

    if (password_verify($senha, $tutor['senha_tutor'])) {
        session_start();
        $_SESSION['usuario'] = $tutor['nome_tutor'];
        $_SESSION['nome_tutor'] = $tutor['nome_tutor'];
        $_SESSION['id_tutor'] = $tutor['id_tutor'];
        $_SESSION['tipo'] = 'tutor';
        header("Location: index_tutor.php");
        exit();
    } else {
        echo "❌Senha incorreta!";
        echo "<br><a href='login.html'>Voltar</a>";
        exit();
    }
}

echo "❌Usuário não encontrado!";
echo "<br><a href='login.html'>Voltar</a>";