<?php
session_start();
require_once "Manipula.php";
$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
}

$id = $_GET['id'];

$resultado = $banco->buscarProdutoPorId($id);

if($resultado->num_rows == 0){
    echo "Produto não encontrado.";
    exit;
}

$dados = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Produto</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="card">

<h1>Editar Produto</h1>

<form action="atualizar_produto.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id_produto" value="<?php echo $dados['id_produto']; ?>">

<input type="text" name="nome_produto" value="<?php echo $dados['nome_produto']; ?>">

<input type="number" step="0.01" name="preco_produto" value="<?php echo $dados['preco_produto']; ?>">

<input type="number" name="quantidade_produto" value="<?php echo $dados['quantidade_produto']; ?>">

<select name="unidade_produto">
    <option value="<?php echo $dados['unidade_produto']; ?>"><?php echo $dados['unidade_produto']; ?></option>
    <option value="kg">KG</option>
    <option value="unidade">Unidade</option>
    <option value="caixa">Caixa</option>
    <option value="bandeja">Bandeja</option>
    <option value="litro">Litro</option>
    <option value="saco">Saco</option>
</select>

<input type="text" name="categoria_produto" value="<?php echo $dados['categoria_produto']; ?>">

<input type="date" name="validade_produto" value="<?php echo $dados['validade_produto']; ?>">

<input type="text" name="local_feira" value="<?php echo $dados['local_feira']; ?>">

<textarea name="descricao_produto"><?php echo $dados['descricao_produto']; ?></textarea>

<?php if(!empty($dados['imagem_produto'])){ ?>
    <p style="color:white; text-align:center;">Imagem atual:</p>
    <img src="<?php echo $dados['imagem_produto']; ?>" class="imagem-preview-produto">
<?php } ?>

<label style="color:white;">Trocar imagem do produto</label>
<input type="file" name="imagem_produto" accept="image/*">

<button type="submit" name="enviar">ATUALIZAR</button>

</form>

<br>

<?php
if($_SESSION['tipo_usuario'] == 'admin'){
    echo '<a href="painel_admin.php"><button>VOLTAR</button></a>';
}else{
    echo '<a href="painel_feirante.php"><button>VOLTAR</button></a>';
}
?>

</div>

</div>

<div class="footer">© copyright caua.ferreira</div>

</body>
</html>
