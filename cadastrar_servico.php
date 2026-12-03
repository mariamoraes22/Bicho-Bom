<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$mensagem = "";
$tipoAlerta = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = $_POST["nome_servico"];
    $desc  = $_POST["desc_servico"];
    $preco = $_POST["preco_servico"];
    $data  = $_POST["data_servico"];
    $hora  = $_POST["hora_servico"];

    $sql = "INSERT INTO tb_servicos (nome_servico, desc_servico, preco_servico, data_servico, hora_servico)
            VALUES ('$nome', '$desc', '$preco', '$data', '$hora')";

    if ($conexao->query($sql)) {
        $mensagem = "✅ Serviço cadastrado com sucesso!";
        $tipoAlerta = "sucesso";
    } else {
        $mensagem = "❌ Erro ao cadastrar o serviço!";
        $tipoAlerta = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Serviço | Bicho Bom</title>
    <link rel="stylesheet" href="cadastrar_servico.css">
</head>

<body>

    <header>
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Cadastrar Novo Serviço</p>
    </header>

    <div class="painel-cadastro">

        <?php if (!empty($mensagem)) { ?>
            <div class="alerta <?php echo $tipoAlerta; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php } ?>

        <form action="cadastrar_servico.php" method="POST" class="form-servico">

            <div class="campo">
                <label>Nome do Serviço:</label>
                <input type="text" name="nome_servico" placeholder="Ex.: Banho e Tosa" required>
            </div>

            <div class="campo">
                <label>Descrição:</label>
                <textarea name="desc_servico" rows="3" placeholder="Descreva os detalhes do serviço..." required></textarea>
            </div>

            <div class="campo">
                <label>Preço (R$):</label>
                <input type="number" step="0.01" min="0.01" name="preco_servico" placeholder="0.00" required>
            </div>

            <div class="linha-dupla">
                <div class="campo">
                    <label>Data:</label>
                    <input type="date" name="data_servico" required>
                </div>

                <div class="campo">
                    <label>Horário:</label>
                    <input type="time" name="hora_servico" required>
                </div>
            </div>

            <button type="submit" class="botao-salvar">Cadastrar Serviço</button>

        </form>

        <div class="rodape-painel">
            <a href="index.php" class="botao-voltar">voltar</a>
        </div>

    </div>

</body>
</html>