<?php
require_once "Manipula.php";

$banco = new Manipula();
$pesquisa = "";

if (isset($_GET['pesquisa'])) {
    $pesquisa = $_GET['pesquisa'];
}

if (!empty($pesquisa)) {
    $resultado = $banco->pesquisarProdutosPublicos($pesquisa);
} else {
    $resultado = $banco->listarProdutosPublicos();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Produtos da Feira</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="index.php">Início</a>
<a href="login.php">Login</a>
<a href="cadastrar_usuario.php">Cadastrar</a>
</div>

<div class="conteudo">

<h1>Produtos Cadastrados</h1>

<form method="GET" class="form-pesquisa">
    <input
        type="text"
        name="pesquisa"
        placeholder="Pesquisar produtos, categoria, local ou feirante"
        value="<?php echo isset($_GET['pesquisa']) ? htmlspecialchars($_GET['pesquisa']) : ''; ?>"
    >
    <button type="submit">Pesquisar</button>
    <a href="produtos.php" class="botao-limpar">Limpar</a>
</form>

<?php if(!empty($pesquisa)){ ?>
    <p class="resultado-pesquisa">Resultado da pesquisa por: <strong><?php echo htmlspecialchars($pesquisa); ?></strong></p>
<?php } ?>

<div class="grade-produtos">

<?php while($produto = $resultado->fetch_assoc()){ ?>

    <div class="card-produto">

        <?php if(!empty($produto['imagem_produto'])){ ?>
            <img src="<?php echo $produto['imagem_produto']; ?>" class="imagem-produto">
        <?php }else{ ?>
            <div class="sem-imagem">Sem imagem</div>
        <?php } ?>

        <h2><?php echo $produto['nome_produto']; ?></h2>

        <p><strong>Preço:</strong> R$ <?php echo $produto['preco_produto']; ?></p>

        <p><strong>Quantidade:</strong> <?php echo $produto['quantidade_produto']; ?> <?php echo $produto['unidade_produto']; ?></p>

        <p><strong>Categoria:</strong> <?php echo $produto['categoria_produto']; ?></p>

        <p><strong>Validade:</strong> <?php echo $produto['validade_produto']; ?></p>

        <p><strong>Local:</strong> <?php echo $produto['local_feira']; ?></p>

        <p><strong>Dono:</strong> <?php echo $produto['nome_usuario']; ?> (<?php echo $produto['tipo_usuario']; ?>)</p>

        <p><strong>Descrição:</strong> <?php echo $produto['descricao_produto']; ?></p>

    </div>

<?php } ?>

</div>

<br>

<a href="index.php"><button>VOLTAR</button></a>

</div>

<div class="footer">© copyright caua.ferreira</div>

</body>
</html>
