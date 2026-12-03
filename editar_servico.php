<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["tipo"] != "funcionario") {
    header("Location: listar.php");
    exit;
}

include "config/conexao.php";

$id = $_GET["id"];
$sql = "SELECT * FROM tb_servicos WHERE id_servicos = $id";
$resultado = $conexao->query($sql);
$servico = $resultado->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Serviço | Bicho Bom</title>
    <link rel="stylesheet" href="cadastrar_servico.css">
</head>
<body>
    <header>
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Editar Serviço</p>
    </header>

    <div class="painel-cadastro">
        <form action="atualizar_servico.php" method="POST" class="form-servico">
            <input type="hidden" name="id_servicos" value="<?php echo $servico["id_servicos"]; ?>">

            <div class="campo">
                <label>Nome do Serviço</label>
                <input type="text" name="nome_servico" value="<?php echo htmlspecialchars($servico["nome_servico"]); ?>" required>
            </div>

            <div class="campo">
                <label>Descrição</label>
                <textarea name="desc_servico" rows="3" required><?php echo htmlspecialchars($servico["desc_servico"]); ?></textarea>
            </div>

            <div class="campo">
                <label>Preço (R$)</label>
                <input type="number" step="0.01" min="0.01" name="preco_servico" value="<?php echo $servico["preco_servico"]; ?>" required>
            </div>

            <div class="linha-dupla">
                <div class="campo">
                    <label>Data</label>
                    <input type="date" name="data_servico" value="<?php echo $servico["data_servico"]; ?>" required>
                </div>

                <div class="campo">
                    <label>Horário</label>
                    <input type="time" name="hora_servico" value="<?php echo $servico["hora_servico"]; ?>" required>
                </div>
            </div>

            <button type="submit" class="botao-salvar">Salvar Alterações</button>
        </form>

        <div class="rodape-painel">
            <a href="listar.php" class="botao-voltar">voltar</a>
        </div>
    </div>
</body>
</html>