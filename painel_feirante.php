<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
}

$id_usuario = $_SESSION['id_usuario'];
$pesquisa = "";

if (isset($_GET['pesquisa'])) {
    $pesquisa = $_GET['pesquisa'];
}

if (!empty($pesquisa)) {
    $resultado = $banco->pesquisarProdutosFeirante($id_usuario, $pesquisa);
} else {
    $resultado = $banco->listarProdutosDoUsuario($id_usuario);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Feirante</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
<a href="cadastrar_produto.php">Cadastrar Produto</a>
<a href="logout.php">Sair</a>
</div>

<div class="conteudo">

<h1>Meus Produtos</h1>

<form method="GET" class="form-pesquisa">
    <input
        type="text"
        name="pesquisa"
        placeholder="Pesquisar meus produtos por nome, categoria, local ou descrição"
        value="<?php echo isset($_GET['pesquisa']) ? htmlspecialchars($_GET['pesquisa']) : ''; ?>"
    >
    <button type="submit">Pesquisar</button>
    <a href="painel_feirante.php" class="botao-limpar">Limpar</a>
</form>

<?php if(!empty($pesquisa)){ ?>
    <p class="resultado-pesquisa">Resultado da pesquisa por: <strong><?php echo htmlspecialchars($pesquisa); ?></strong></p>
<?php } ?>

<table>
<tr>
<th>ID</th>
<th>Imagem</th>
<th>Produto</th>
<th>Preço</th>
<th>Quantidade</th>
<th>Unidade</th>
<th>Categoria</th>
<th>Validade</th>
<th>Local</th>
<th>Descrição</th>
<th>Ações</th>
</tr>

<?php while($dados = $resultado->fetch_assoc()){ ?>

<tr>
<td><?php echo $dados['id_produto']; ?></td>
<td>
<?php if(!empty($dados['imagem_produto'])){ ?>
    <img src="<?php echo $dados['imagem_produto']; ?>" class="imagem-tabela">
<?php }else{ echo "Sem imagem"; } ?>
</td>
<td><?php echo $dados['nome_produto']; ?></td>
<td>R$ <?php echo $dados['preco_produto']; ?></td>
<td><?php echo $dados['quantidade_produto']; ?></td>
<td><?php echo $dados['unidade_produto']; ?></td>
<td><?php echo $dados['categoria_produto']; ?></td>
<td><?php echo $dados['validade_produto']; ?></td>
<td><?php echo $dados['local_feira']; ?></td>
<td><?php echo $dados['descricao_produto']; ?></td>
<td>
<a href="editar_produto.php?id=<?php echo $dados['id_produto']; ?>">Editar</a>
|
<a href="deletar_produto.php?id=<?php echo $dados['id_produto']; ?>">Deletar</a>
</td>
</tr>

<?php } ?>

</table>

<br>

<a href="index.php">
<button>VOLTAR</button>
</a>

</div>

<div class="footer">© copyright caua.ferreira</div>

</body>
</html>
