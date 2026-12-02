<?php
session_start();
require_once "Manipula.php";
$banco = new Manipula();

if($_SESSION['tipo_usuario'] != 'admin' && $_SESSION['tipo_usuario'] != 'feirante'){
    header("Location: login.php");
}

$id = $_GET['id'];

$resultado = $banco->buscarUsuarioPorId($id);
$dados = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="card">

<h1>Editar Usuário</h1>

<form action="atualizar_usuario.php" method="POST">

<input type="hidden" name="id_usuario" value="<?php echo $dados['id_usuario']; ?>">

<input type="text" name="nome_usuario" value="<?php echo $dados['nome_usuario']; ?>">

<input type="text" name="cpf" maxlength="14" oninput="mascaraCPF(this)" value="<?php echo $dados['cpf']; ?>">

<input type="text" name="telefone" maxlength="15" oninput="mascaraTelefone(this)" value="<?php echo $dados['telefone']; ?>">

<input type="text" name="area_de_producao" value="<?php echo $dados['area_de_producao']; ?>">

<select name="tipo_usuario">
<option value="admin" <?php if($dados['tipo_usuario'] == 'admin'){ echo "selected"; } ?>>Admin</option>
<option value="feirante" <?php if($dados['tipo_usuario'] == 'feirante'){ echo "selected"; } ?>>Feirante</option>
</select>

<br><br>

<button type="submit" name="enviar">ATUALIZAR</button>

</form>

<br>

<a href="painel_admin.php">
<button>VOLTAR</button>
</a>

</div>

</div>



<script>
function mascaraCPF(cpf){
    let valor = cpf.value;
    valor = valor.replace(/\D/g, "");
    valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
    valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
    valor = valor.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    cpf.value = valor;
}

function mascaraTelefone(telefone){
    let valor = telefone.value;
    valor = valor.replace(/\D/g, "");
    valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
    valor = valor.replace(/(\d{5})(\d)/, "$1-$2");
    telefone.value = valor;
}
</script>

<div class="footer">© copyright caua.ferreira</div>
</body>
</html>
