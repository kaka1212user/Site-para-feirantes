<?php
session_start();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro Produto</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h1>Cadastro de Produto</h1>

<form action="salvar_produto.php" method="POST" enctype="multipart/form-data">

<input type="text" name="nome_produto" placeholder="Nome do produto">

<input type="number" step="0.01" name="preco_produto" placeholder="Preço">

<input type="number" name="quantidade_produto" placeholder="Quantidade disponível" >

<select name="unidade_produto" >
    <option value="">Selecione a unidade</option>
    <option value="kg">KG</option>
    <option value="unidade">Unidade</option>
    <option value="caixa">Caixa</option>
    <option value="bandeja">Bandeja</option>
    <option value="litro">Litro</option>
    <option value="saco">Saco</option>
</select>

<input type="text" name="categoria_produto" placeholder="Categoria do produto">

<input type="date" name="validade_produto">

<input type="text" name="local_feira" placeholder="Local da feira">

<textarea name="descricao_produto" placeholder="Descrição detalhada"></textarea>

<label style="color:white;">Imagem do produto</label>
<input type="file" name="imagem_produto" accept="image/*">

<button type="submit" name="enviar">SALVAR PRODUTO</button>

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
