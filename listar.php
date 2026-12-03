<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$pesquisa = $_GET['pesquisa'] ?? "";

$sql = "SELECT * FROM tb_servicos
        WHERE nome_servico LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Nossos Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="listar.css">
</head>

<body>

    <header>
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Nossos Serviços</p>
    </header>

    <div class="painel-principal">
        <div>

            <h2>Lista de Serviços</h2>
            <form class="barra-pesquisa" action="listar.php" method="GET">
                <input type="text" name="pesquisa" placeholder="Pesquisar serviços..." value="<?php echo htmlspecialchars($pesquisa); ?>">
                <button type="submit">Pesquisar</button>
            </form>

            <div class="grid-cards">

                <?php 
                $encontrou = false;
                while ($servico = $resultado->fetch(PDO::FETCH_ASSOC)) { 
                    $encontrou = true;
                ?>
                    <div class="card">

                        <h3><?php echo htmlspecialchars($servico["nome_servico"]); ?></h3>

                        <p class="descricao"><?php echo htmlspecialchars($servico["desc_servico"]); ?></p>

                        <p class="info-destaque">
                            Data: <?php echo date('d/m/Y', strtotime($servico["data_servico"])); ?><br>
                            Hora: <?php echo htmlspecialchars($servico["hora_servico"]); ?>
                        </p>

                        <p class="preco">
                            R$ <?php echo number_format((float)$servico["preco_servico"], 2, ',', '.'); ?>
                        </p>

                        <a href="agendar.php?id=<?php echo $servico["id_servicos"]; ?>" class="botao-selecionar">
                            Selecionar
                        </a>

                        <?php if (isset($_SESSION["tipo"]) && $_SESSION["tipo"] == "funcionario") { ?>
                            <div style="display: flex; gap: 10px; justify-content: center; margin-top: 12px;">
                                <a href="editar_servico.php?id=<?php echo $servico["id_servicos"]; ?>" class="botao-selecionar" style="margin: 0;">Editar</a>
                                <a href="excluir_servico.php?id=<?php echo $servico["id_servicos"]; ?>" class="botao-selecionar" style="background-color: #d9534f; margin: 0;">Excluir</a>
                            </div>
                        <?php } ?>

                    </div>

                <?php } ?>

                <?php if (!$encontrou) { ?>
                    <p class="aviso-vazio">Nenhum serviço encontrado.</p>
                <?php } ?>

            </div>
        </div>

        <div class="rodape-painel">
            <?php if (isset($_SESSION["tipo"]) && $_SESSION["tipo"] == "tutor") { ?>
                <a href="index_tutor.php" class="botao-voltar">voltar</a>
            <?php } else { ?>
                <a href="index.php" class="botao-voltar">voltar</a>
            <?php } ?>
        </div>

    </div>

</body>

</html>