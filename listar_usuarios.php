<?php
session_start();
require_once "Manipula.php";

$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
}

$resultado = $banco->listarUsuarios();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Usuários</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div style="padding:20px; color:white;">

<h1>Usuários Cadastrados</h1>

<table>
<tr>
<th>ID</th>
<th>Nome</th>
<th>CPF</th>
<th>Telefone</th>
<th>Área</th>
<th>Tipo</th>
</tr>

<?php while($dados = $resultado->fetch_assoc()){ ?>

<tr>
<td><?php echo $dados['id_usuario']; ?></td>
<td><?php echo $dados['nome_usuario']; ?></td>
<td><?php echo $dados['cpf']; ?></td>
<td><?php echo $dados['telefone']; ?></td>
<td><?php echo $dados['area_de_producao']; ?></td>
<td><?php echo $dados['tipo_usuario']; ?></td>
</tr>

<?php } ?>

</table>

<br>

<a href="painel_admin.php">
<button>VOLTAR</button>
</a>

</div>

<div class="footer">© copyright caua.ferreira</div>
</body>
</html>
